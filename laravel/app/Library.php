<?php
namespace App;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Library
{
    public const FOLDERS = ['Surat Keputusan','Surat Dinas','Peta Wilayah','Laporan'];
    private const LIMIT = 524288000;

    public function index()
    {
        $id = auth()->id();
        $files = DB::table('arsiva_files as f')
            ->join('arsiva_users as u','u.id','=','f.owner')
            ->leftJoin('arsiva_inbox as i',function($q) use($id){
                $q->on('i.file_id','=','f.id')->where('i.recipient',$id);
            })->where(function($q) use($id){
                $q->where('f.owner',$id)->orWhere(function($q){
                    $q->whereNotNull('i.recipient')->whereNull('f.deleted_at');
                });
            })->orderByDesc('f.id')
            ->get(['f.id','f.owner','f.name','folder','bytes','starred','expires','f.created_at','deleted_at','u.name as author','i.sent_at']);
        $sent = DB::table('arsiva_inbox as i')->join('arsiva_files as f','f.id','=','i.file_id')
            ->join('arsiva_users as u','u.id','=','i.recipient')->where('f.owner',$id)
            ->get(['i.file_id','u.name','u.email'])->groupBy('file_id');
        foreach ($files as $f) {
            $f->mine = $f->owner == $id;
            $f->starred = $f->mine && $f->starred;
            $f->shared = $f->mine && $f->expires && now()->lt($f->expires);
            $f->recipients = $sent->get($f->id,[]);
        }
        return response()->json(['files'=>$files,'capacity'=>self::LIMIT])->header('Cache-Control','no-store');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'folder'=>'required|in:'.implode(',',self::FOLDERS),
            'files'=>'required|array|min:1|max:5',
            'files.*'=>'required|file|max:10240|extensions:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,txt,csv|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,txt,csv'
        ],['files.*.*'=>'Periksa jenis file dan batas 10 MB per file.']);
        $uploads = $request->file('files');
        DB::transaction(function() use($uploads,$request){
            $owner = auth()->id();
            User::whereKey($owner)->lockForUpdate()->firstOrFail();
            $used = DB::table('arsiva_files')->where('owner',$owner)->sum('bytes');
            abort_if($used + collect($uploads)->sum(fn($f)=>$f->getSize()) > self::LIMIT,422,'Ruang penuh. Kosongkan sampah terlebih dahulu.');
            foreach ($uploads as $file) {
                $name = preg_replace('/[[:cntrl:]]/u','',$file->getClientOriginalName());
                abort_if(mb_strlen($name)>200,422,'Nama file maksimal 200 karakter.');
                $id = DB::table('arsiva_files')->insertGetId([
                    'name'=>$name,'folder'=>$request->folder,'owner'=>$owner,
                    'bytes'=>$file->getSize(),'created_at'=>now(),
                ]);
                DB::table('arsiva_data')->insert(['file_id'=>$id,'payload'=>base64_encode($file->get())]);
            }
        });
        return ['count'=>count($uploads)];
    }

    public function change(Request $r,int $id)
    {
        return DB::transaction(function() use($r,$id){
            $q = DB::table('arsiva_files')->where(['owner'=>auth()->id(),'id'=>$id]);
            $file = $q->lockForUpdate()->first();
            abort_unless($file,404);
            $op = $r->input('action');
            if ($file->deleted_at) {
                if ($op==='restore') $q->update(['deleted_at'=>null]);
                elseif ($op==='destroy') $q->delete();
                else abort(409);
                return ['ok'=>true];
            }
            switch ($op) {
                case 'star':
                    $q->update(['starred'=>!$file->starred]);
                    break;
                case 'trash':
                    $q->update(['deleted_at'=>now(),'expires'=>null,'link_hash'=>null]);
                    DB::table('arsiva_inbox')->where('file_id',$id)->delete();
                    break;
                case 'move':
                    $r->validate(['folder'=>'required|in:'.implode(',',self::FOLDERS)]);
                    $q->update(['folder'=>$r->folder]);
                    break;
                case 'send':
                    $r->validate(['email'=>'required|email|max:254']);
                    $to = User::whereEmail(strtolower($r->email))->first();
                    abort_if(!$to || $to->id===auth()->id(),422,'Gunakan email anggota lain yang sudah terdaftar.');
                    DB::table('arsiva_inbox')->updateOrInsert(['recipient'=>$to->id,'file_id'=>$id],['sent_at'=>now()]);
                    break;
                case 'remove':
                    $r->validate(['email'=>'required|email']);
                    DB::table('arsiva_inbox')->where('file_id',$id)
                        ->where('recipient',User::whereEmail($r->email)->value('id'))->delete();
                    break;
                case 'link':
                    $token = Str::random(64);
                    $q->update(['link_hash'=>hash('sha256',$token),'expires'=>now()->addDay()]);
                    return ['path'=>'/s/'.$token];
                case 'revoke':
                    $q->update(['link_hash'=>null,'expires'=>null]);
                    break;
                default: abort(422,'Pilihan tidak tersedia.');
            }
            return ['ok'=>true];
        });
    }

    public function download(int $id)
    {
        $file = DB::table('arsiva_files')->where('id',$id)->whereNull('deleted_at')->first();
        abort_unless($file && ($file->owner==auth()->id() || DB::table('arsiva_inbox')
            ->where(['file_id'=>$id,'recipient'=>auth()->id()])->exists()),404);
        return $this->stream($file);
    }

    public function shared(string $token)
    {
        $file = DB::table('arsiva_files')->where('link_hash',hash('sha256',$token))
            ->whereNull('deleted_at')->where('expires','>',now())->first();
        abort_unless($file,404);
        return $this->stream($file);
    }

    private function stream($file)
    {
        $payload = DB::table('arsiva_data')->where('file_id',$file->id)->value('payload');
        return response()->streamDownload(function() use($payload){
            echo base64_decode($payload);
        },$file->name,['Content-Type'=>'application/octet-stream','X-Content-Type-Options'=>'nosniff','Cache-Control'=>'private, no-store']);
    }
}
