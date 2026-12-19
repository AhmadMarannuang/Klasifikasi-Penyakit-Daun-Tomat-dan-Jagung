<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\DetectionHistory;
use App\Http\Controllers\AIController;
use App\Http\Controllers\AuthController;

Route::view('/', 'welcome')->name('home');

// Halaman Form Upload Gambar
Route::get('/upload-gambar', function (Illuminate\Http\Request $request) {
    if ($request->boolean('new')) {
        session()->forget(['result', 'error']);
    }

    return view('upload');
})->name('upload');

Route::get('/riwayat', function (Illuminate\Http\Request $request) {
    $search = trim((string) $request->query('search', ''));
    $date = (string) $request->query('date', '');
    $status = (string) $request->query('status', '');
    $statuses = ['Aman', 'Terdeteksi'];

    $histories = $request->user()
        ? $request->user()->detectionHistories()
        ->when($search !== '', fn ($query) => $query->where('disease_name', 'like', '%' . $search . '%'))
        ->when($date !== '', fn ($query) => $query->whereDate('created_at', $date))
        ->when(in_array($status, $statuses, true), fn ($query) => $query->where('status', $status))
        ->latest()
        ->get()
        : collect();

    return view('history', compact('histories', 'search', 'date', 'status', 'statuses'));
})->name('history');

Route::get('/riwayat/{history}/download', [AIController::class, 'downloadHistoryPdf'])
    ->middleware('auth')
    ->name('history.download');

Route::post('/gemini', [AIController::class, 'interpret'])
    ->name('gemini.interpret');

Route::delete('/riwayat/{history}', [AIController::class, 'deleteHistory'])
    ->middleware('auth')
    ->name('history.delete');

Route::get('/account', function () {
    return view('account');
})->name('account');

Route::middleware('auth')->group(function () {
Route::get('/account/edit', function (Illuminate\Http\Request $request) {
    $account = $request->user();

    return view('account-edit', compact('account'));
})->name('account.edit');

Route::post('/account/edit', function (Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:100'],
        'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($request->user())],
        'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($request->user())],
    ]);

    $request->user()->update($validated);

    return redirect()->route('account')->with('success', 'Profil berhasil diperbarui.');
})->name('account.update');

Route::post('/account/delete', function (Illuminate\Http\Request $request) {
    $request->user()->delete();
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home')->with('success', 'Akun berhasil dihapus.');
})->name('account.delete');
});

Route::get('/daftar', [AuthController::class, 'showRegister'])->middleware('guest')->name('register');
Route::post('/daftar', [AuthController::class, 'register'])->middleware('guest');
Route::get('/masuk', [AuthController::class, 'showLogin'])->middleware('guest')->name('login');
Route::post('/masuk', [AuthController::class, 'login'])->middleware('guest');
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

 $diseases = [
    ['slug' => 'tanaman-sehat', 'name' => 'Tanaman Sehat', 'tag' => 'Healthy', 'image' => 'Corn_healthy.jpg', 'color' => 'green', 'description' => 'Daun tanaman dalam kondisi sehat tanpa adanya gejala penyakit.', 'cause' => 'Tanaman tidak menunjukkan infeksi penyakit.', 'symptoms' => ['Warna daun hijau merata.', 'Pertumbuhan tanaman berjalan normal.', 'Tidak terdapat bercak atau perubahan bentuk daun.'], 'impact' => ['Fotosintesis berlangsung optimal.', 'Pertumbuhan dan hasil tanaman tetap terjaga.'], 'treatment' => ['Lanjutkan penyiraman dan pemupukan sesuai kebutuhan.', 'Lakukan pemantauan rutin untuk mendeteksi perubahan sejak dini.']],
    ['slug' => 'cercospora-leaf-spot', 'name' => 'Cercospora Leaf Spot', 'tag' => 'Cercospora leaf spot', 'image' => 'Corn_Cercospora leaf spot.JPG', 'color' => 'orange', 'description' => 'Bercak cokelat keabu-abuan muncul pada permukaan daun.', 'cause' => 'Disebabkan oleh jamur Cercospora yang berkembang pada kondisi lembap.', 'symptoms' => ['Bercak kecil cokelat keabu-abuan pada daun.', 'Bercak dapat melebar dan menyatu.', 'Daun menguning lalu mengering.'], 'impact' => ['Mengurangi luas daun yang aktif berfotosintesis.', 'Pertumbuhan tanaman dan hasil panen dapat menurun.'], 'treatment' => ['Buang daun yang terinfeksi.', 'Jaga sirkulasi udara dan kebersihan lahan.', 'Gunakan fungisida sesuai petunjuk jika serangan berkembang.']],
    ['slug' => 'common-rust', 'name' => 'Common Rust', 'tag' => 'Common rust', 'image' => 'Corn_Common rust.JPG', 'color' => 'blue', 'description' => 'Bercak seperti karat berwarna cokelat kemerahan pada daun.', 'cause' => 'Disebabkan oleh jamur Puccinia sorghi.', 'symptoms' => ['Muncul bintik atau pustula kecil berwarna cokelat kemerahan hingga cokelat tua pada permukaan daun.', 'Pustula dapat muncul pada kedua sisi daun dan semakin banyak seiring perkembangan penyakit.', 'Daun yang terinfeksi dapat menguning dan mengering.'], 'impact' => ['Menghambat fotosintesis.', 'Mengganggu pertumbuhan tanaman.', 'Menurunkan hasil panen.'], 'treatment' => ['Gunakan varietas jagung yang tahan atau toleran terhadap penyakit karat.', 'Jaga kebersihan lahan dan kurangi sumber inokulum dari sisa tanaman terinfeksi.', 'Lakukan pemantauan rutin.', 'Gunakan fungisida yang sesuai apabila serangan sudah cukup tinggi.']],
    ['slug' => 'northern-leaf-blight', 'name' => 'Northern Leaf Blight', 'tag' => 'Northern Leaf Blight', 'image' => 'Corn_Northern leaf blight.JPG', 'color' => 'yellow', 'description' => 'Lesi memanjang berwarna abu-abu kehijauan pada daun.', 'cause' => 'Disebabkan oleh jamur Exserohilum turcicum pada kondisi lembap.', 'symptoms' => ['Muncul lesi memanjang berwarna hijau keabu-abuan.', 'Lesi membesar dan membuat daun mengering.', 'Infeksi dapat menyebar ke banyak daun.'], 'impact' => ['Mengurangi fotosintesis.', 'Tanaman tumbuh lebih lemah dan hasil panen menurun.'], 'treatment' => ['Lakukan sanitasi lahan setelah panen.', 'Gunakan varietas yang lebih tahan.', 'Gunakan fungisida sesuai kebutuhan dan petunjuk.']],
    ['slug' => 'bacterial-spot', 'name' => 'Bacterial Spot', 'tag' => 'Bacterial spot', 'image' => 'Tomato_Bacterial sport.JPG', 'color' => 'purple', 'description' => 'Bercak kecil gelap yang dapat menyebabkan daun menguning.', 'cause' => 'Disebabkan oleh bakteri yang mudah menyebar melalui percikan air.', 'symptoms' => ['Bercak kecil berwarna gelap pada daun.', 'Daun dapat menguning dan rontok.', 'Bercak juga dapat muncul pada batang atau buah.'], 'impact' => ['Mengurangi kemampuan fotosintesis.', 'Kualitas dan jumlah hasil panen dapat menurun.'], 'treatment' => ['Hindari menyiram dari atas.', 'Singkirkan bagian tanaman yang terinfeksi.', 'Gunakan benih sehat dan jaga kebersihan alat.']],
    ['slug' => 'early-blight', 'name' => 'Early Blight', 'tag' => 'Early blight', 'image' => 'Tomato_Early blight.JPG', 'color' => 'lime', 'description' => 'Bercak berbentuk lingkaran dengan pola cincin pada daun.', 'cause' => 'Disebabkan oleh jamur Alternaria solani.', 'symptoms' => ['Bercak cokelat berbentuk lingkaran.', 'Terlihat pola cincin seperti target pada bercak.', 'Daun menguning dan gugur.'], 'impact' => ['Tanaman kehilangan banyak daun.', 'Buah berukuran lebih kecil dan hasil panen menurun.'], 'treatment' => ['Bersihkan daun yang sakit.', 'Pastikan tanaman mendapat sirkulasi udara cukup.', 'Hindari kelembapan berlebih pada daun.']],
    ['slug' => 'late-blight', 'name' => 'Late Blight', 'tag' => 'Late blight', 'image' => 'Tomato_Late blight.JPG', 'color' => 'black', 'description' => 'Bercak gelap menyebar cepat pada daun dan batang tanaman.', 'cause' => 'Disebabkan oleh patogen Phytophthora infestans.', 'symptoms' => ['Bercak basah berwarna hijau tua hingga cokelat.', 'Bercak meluas dengan cepat saat udara lembap.', 'Daun dan batang dapat menghitam.'], 'impact' => ['Kerusakan tanaman dapat terjadi dengan cepat.', 'Hasil panen berkurang atau gagal.'], 'treatment' => ['Pisahkan tanaman terinfeksi.', 'Buang bagian tanaman yang sakit dengan aman.', 'Lakukan pengendalian sedini mungkin.']],
    ['slug' => 'leaf-mold', 'name' => 'Leaf Mold', 'tag' => 'Leaf Mold', 'image' => 'Tomato_leaf mold.JPG', 'color' => 'gray', 'description' => 'Lapisan seperti jamur muncul terutama di bagian bawah daun.', 'cause' => 'Disebabkan oleh jamur yang menyukai kelembapan tinggi dan ventilasi rendah.', 'symptoms' => ['Bercak kuning pucat pada permukaan atas daun.', 'Lapisan jamur terlihat di bagian bawah daun.', 'Daun mengering dan gugur.'], 'impact' => ['Mengurangi fotosintesis.', 'Pertumbuhan tanaman dan produksi buah terganggu.'], 'treatment' => ['Kurangi kelembapan di sekitar tanaman.', 'Tingkatkan ventilasi.', 'Buang daun yang sudah terinfeksi.']],
    ['slug' => 'septoria-leaf-spot', 'name' => 'Septoria Leaf Spot', 'tag' => 'Septoria leaf spot', 'image' => 'Tomato_Septoria leaf spot.JPG', 'color' => 'red', 'description' => 'Bercak kecil dengan pusat terang dan tepi gelap pada daun.', 'cause' => 'Disebabkan oleh jamur Septoria lycopersici.', 'symptoms' => ['Bercak kecil dengan pusat berwarna terang.', 'Tepi bercak berwarna gelap.', 'Daun menguning lalu gugur dari bagian bawah tanaman.'], 'impact' => ['Mengurangi luas daun produktif.', 'Tanaman menjadi lemah dan hasil panen menurun.'], 'treatment' => ['Buang daun terinfeksi.', 'Hindari kontak air langsung dengan daun.', 'Jaga kebersihan lahan dan sirkulasi udara.']],
    ['slug' => 'tomato-healthy', 'name' => 'Tomato Sehat', 'tag' => 'Healthy', 'image' => 'Tomato_healthy.JPG', 'color' => 'green', 'description' => 'Daun tomat tampak hijau dan tumbuh normal tanpa gejala penyakit yang terlihat.', 'cause' => 'Sampel termasuk kategori sehat dan tidak menunjukkan gejala penyakit.', 'symptoms' => ['Warna daun relatif merata.', 'Daun tidak menunjukkan bercak atau pola mosaik.', 'Pertumbuhan tanaman tampak normal.'], 'impact' => ['Daun dapat menjalankan fotosintesis secara normal.', 'Tanaman berpotensi tumbuh dan berbuah dengan baik.'], 'treatment' => ['Lanjutkan penyiraman dan pemupukan sesuai kebutuhan.', 'Pantau tanaman secara rutin agar perubahan dapat diketahui sejak dini.']],
    ['slug' => 'spider-mites', 'name' => 'Spider Mites (Tungau)', 'tag' => 'Spider mites', 'image' => 'Tomato_Spider mites.JPG', 'color' => 'purple', 'description' => 'Serangan tungau dapat menimbulkan bintik-bintik pucat dan jaring halus pada daun tomat.', 'cause' => 'Disebabkan oleh tungau laba-laba, termasuk Tetranychus urticae, yang sering berkembang saat kondisi panas dan kering.', 'symptoms' => ['Bintik kecil pucat atau kekuningan pada daun.', 'Daun dapat tampak kusam atau perunggu.', 'Jaring halus mungkin terlihat di bawah daun atau di antara tangkai.'], 'impact' => ['Kerusakan daun mengurangi fotosintesis.', 'Serangan berat dapat membuat daun mengering dan pertumbuhan tanaman terganggu.'], 'treatment' => ['Periksa bagian bawah daun dan singkirkan daun yang terserang berat.', 'Kurangi debu dan jaga kelembapan tanaman secara wajar.', 'Gunakan pengendalian tungau yang sesuai label atau musuh alami bila diperlukan.']],
    ['slug' => 'target-spot', 'name' => 'Target Spot', 'tag' => 'Target spot', 'image' => 'Tomato_Target spot.JPG', 'color' => 'orange', 'description' => 'Bercak daun dapat membesar dengan pola lingkaran menyerupai sasaran.', 'cause' => 'Disebabkan oleh jamur Corynespora cassiicola, terutama ketika kondisi lembap mendukung infeksi.', 'symptoms' => ['Bercak cokelat dengan lingkaran konsentris.', 'Bercak dapat memiliki tepi kekuningan dan menyatu.', 'Daun yang terserang berat dapat menguning atau gugur.'], 'impact' => ['Luas daun produktif berkurang.', 'Infeksi berat dapat melemahkan tanaman dan menurunkan hasil.'], 'treatment' => ['Buang sisa tanaman terinfeksi dan jaga kebersihan lahan.', 'Hindari membasahi daun saat menyiram dan perbaiki sirkulasi udara.', 'Gunakan fungisida terdaftar sesuai label bila diperlukan.']],
    ['slug' => 'tomato-mosaic-virus', 'name' => 'Tomato Mosaic Virus', 'tag' => 'Mosaic virus', 'image' => 'Tomato_mosaic virus.JPG', 'color' => 'blue', 'description' => 'Infeksi virus dapat membuat daun belang dengan pola hijau muda dan hijau tua.', 'cause' => 'Disebabkan oleh Tomato mosaic virus (ToMV), yang dapat menyebar melalui benih atau alat dan tangan yang terkontaminasi.', 'symptoms' => ['Pola mosaik hijau muda dan tua pada daun.', 'Daun dapat menyempit, keriting, atau berubah bentuk.', 'Pertumbuhan tanaman dapat terhambat.'], 'impact' => ['Pertumbuhan dan pembentukan buah dapat terganggu.', 'Tanaman terinfeksi dapat menjadi sumber penularan.'], 'treatment' => ['Tidak ada pengobatan yang menghilangkan virus dari tanaman.', 'Cabut dan buang tanaman terinfeksi dengan benar.', 'Gunakan benih sehat serta bersihkan tangan dan alat sebelum berpindah tanaman.']],
    ['slug' => 'tomato-yellow-leaf-curl-virus', 'name' => 'Tomato Yellow Leaf Curl Virus', 'tag' => 'Yellow leaf curl virus', 'image' => 'Tomato_Yellow Leaf Curl Virus.JPG', 'color' => 'yellow', 'description' => 'Daun menguning dan menggulung ke atas; tanaman dapat tumbuh kerdil.', 'cause' => 'Disebabkan oleh Tomato yellow leaf curl virus (TYLCV), yang terutama ditularkan oleh kutu kebul.', 'symptoms' => ['Tepi daun menguning dan menggulung ke atas.', 'Daun baru berukuran kecil dan pertumbuhannya terhambat.', 'Tanaman dapat berbunga atau berbuah lebih sedikit.'], 'impact' => ['Pertumbuhan tanaman terhambat.', 'Jumlah dan kualitas buah dapat menurun.'], 'treatment' => ['Gunakan bibit sehat dan varietas yang tahan bila tersedia.', 'Kendalikan kutu kebul dengan cara yang sesuai dan singkirkan tanaman terinfeksi.', 'Gunakan perangkap atau pelindung tanaman serta hindari pemakaian pestisida yang tidak sesuai label.']],
];

$cornDiseaseSlugs = ['tanaman-sehat', 'cercospora-leaf-spot', 'common-rust', 'northern-leaf-blight'];
$diseaseGroups = collect($diseases)->groupBy(function (array $disease) use ($cornDiseaseSlugs) {
    return in_array($disease['slug'], $cornDiseaseSlugs, true) ? 'Jagung' : 'Tomat';
});

Route::get('/informasi-penyakit', function () use ($diseases, $diseaseGroups) {
    return view('disease-info', compact('diseases', 'diseaseGroups'));
})->name('disease.info');

Route::get('/informasi-penyakit/{slug}', function (string $slug) use ($diseases) {
    $disease = collect($diseases)->firstWhere('slug', $slug);

    abort_if($disease === null, 404);

    return view('disease-detail', compact('disease'));
})->name('disease.detail');

// Proses Kirim Gambar ke FastAPI AI
Route::post('/predict', [AIController::class, 'predict'])->name('predict');
Route::post('/save-result', [AIController::class, 'saveResult'])
    ->middleware('auth')
    ->name('result.save');