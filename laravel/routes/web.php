<?php
use App\User;
use App\Library;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB,Hash,Route};

Route::get('/health', function () {
    DB::select('select 1');
    return ['status'=>'ok','db'=>'ok'];
});
Route::view('/masuk','login')->name('login');
Route::post('/masuk', function(Request $r){
    $r->validate(['email'=>'required|email|max:254','password'=>'required|string|max:72']);
    $email = strtolower($r->email);
    if ($r->input('mode') === 'daftar') {
        $r->validate(['name'=>'required|string|max:80','password'=>'min:10','invite'=>'required|string']);
        $code = (string) env('ARSIVA_INVITE');
        if ($code === '' || !hash_equals($code,$r->invite)) {
            return back()->withErrors(['Kode undangan tidak valid. Hubungi koordinator.']);
        }
        if (User::whereEmail($email)->exists()) return back()->withErrors(['Alamat sudah terdaftar. Silakan masuk.']);
        Auth::login(User::create(['email'=>$email,'name'=>$r->name,'password'=>Hash::make($r->password)]));
    } elseif (!Auth::attempt(['email'=>$email,'password'=>$r->password])) {
        return back()->withErrors(['Email atau kata sandi salah.']);
    }
    $r->session()->regenerate();
    return redirect('/');
})->middleware('throttle:10,1');
Route::post('/keluar',function(Request $r){
    Auth::logout();
    $r->session()->invalidate();
    $r->session()->regenerateToken();
    return redirect('/masuk');
});
Route::get('/s/{token}',[Library::class,'shared'])->middleware('throttle:45,1');
Route::middleware('auth')->group(function(){
    Route::view('/','home');
    Route::get('/arsip',[Library::class,'index']);
    Route::get('/unduh/{id}',[Library::class,'download'])->whereNumber('id');
    Route::post('/unggah',[Library::class,'upload'])->middleware('throttle:30,1');
    Route::post('/arsip/{id}',[Library::class,'change'])->whereNumber('id')->middleware('throttle:90,1');
});
