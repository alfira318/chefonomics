<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property int|null $user_id
 * @property int $kategori_bahan_id
 * @property int $satuan_id
 * @property string $nama_bahan
 * @property float $harga_beli
 * @property float $kuantitas_beli
 * @property string $status
 * @property \Illuminate\Support\Carbon $created_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\DetailResep> $detailResep
 * @property-read int|null $detail_resep_count
 * @property-read float $harga_satuan_dasar
 * @property-read \App\Models\KategoriBahan $kategori
 * @property-read \App\Models\Satuan $satuan
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BahanBaku newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BahanBaku newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BahanBaku query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BahanBaku whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BahanBaku whereHargaBeli($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BahanBaku whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BahanBaku whereKategoriBahanId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BahanBaku whereKuantitasBeli($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BahanBaku whereNamaBahan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BahanBaku whereSatuanId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BahanBaku whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BahanBaku whereUserId($value)
 */
	class BahanBaku extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $resep_id
 * @property int $bahan_id
 * @property int|null $satuan_id
 * @property float $takaran
 * @property float $subtotal_biaya
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\BahanBaku $bahan
 * @property-read \App\Models\Resep $resep
 * @property-read \App\Models\Satuan|null $satuan
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetailResep newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetailResep newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetailResep query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetailResep whereBahanId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetailResep whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetailResep whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetailResep whereResepId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetailResep whereSatuanId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetailResep whereSubtotalBiaya($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetailResep whereTakaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetailResep whereUpdatedAt($value)
 */
	class DetailResep extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int $resep_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Resep $resep
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FavoritResep newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FavoritResep newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FavoritResep query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FavoritResep whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FavoritResep whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FavoritResep whereResepId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FavoritResep whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FavoritResep whereUserId($value)
 */
	class FavoritResep extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $resep_id
 * @property int $nomor_langkah
 * @property string|null $judul_langkah
 * @property string $deskripsi
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Resep $resep
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InstruksiResep newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InstruksiResep newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InstruksiResep query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InstruksiResep whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InstruksiResep whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InstruksiResep whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InstruksiResep whereJudulLangkah($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InstruksiResep whereNomorLangkah($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InstruksiResep whereResepId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InstruksiResep whereUpdatedAt($value)
 */
	class InstruksiResep extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $nama_kategori
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\BahanBaku> $bahanBaku
 * @property-read int|null $bahan_baku_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KategoriBahan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KategoriBahan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KategoriBahan query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KategoriBahan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KategoriBahan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KategoriBahan whereNamaKategori($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KategoriBahan whereUpdatedAt($value)
 */
	class KategoriBahan extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $nama_kategori
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Resep> $reseps
 * @property-read int|null $reseps_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KategoriResep newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KategoriResep newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KategoriResep query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KategoriResep whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KategoriResep whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KategoriResep whereNamaKategori($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|KategoriResep whereUpdatedAt($value)
 */
	class KategoriResep extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $resep_id
 * @property int $guru_id
 * @property int $nilai
 * @property string|null $catatan
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $guru
 * @property-read \App\Models\Resep $resep
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PenilaianResep newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PenilaianResep newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PenilaianResep query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PenilaianResep whereCatatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PenilaianResep whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PenilaianResep whereGuruId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PenilaianResep whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PenilaianResep whereNilai($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PenilaianResep whereResepId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PenilaianResep whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PenilaianResep whereUpdatedAt($value)
 */
	class PenilaianResep extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int $kategori_resep_id
 * @property string $judul_resep
 * @property int $porsi
 * @property string|null $foto
 * @property string|null $deskripsi
 * @property float $total_biaya
 * @property float $biaya_per_porsi
 * @property float|null $harga_jual
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\DetailResep> $detailResep
 * @property-read int|null $detail_resep_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\FavoritResep> $favorits
 * @property-read int|null $favorits_count
 * @property-read string $foto_url
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\InstruksiResep> $instruksi
 * @property-read int|null $instruksi_count
 * @property-read \App\Models\KategoriResep $kategori
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PenilaianResep> $penilaians
 * @property-read int|null $penilaians_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resep newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resep newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resep query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resep whereBiayaPerPorsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resep whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resep whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resep whereFoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resep whereHargaJual($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resep whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resep whereJudulResep($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resep whereKategoriResepId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resep wherePorsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resep whereTotalBiaya($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resep whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resep whereUserId($value)
 */
	class Resep extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $bahan_id
 * @property numeric $harga_lama
 * @property numeric $harga_baru
 * @property string $updated_at
 * @property-read \App\Models\BahanBaku $bahan
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RiwayatHarga newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RiwayatHarga newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RiwayatHarga query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RiwayatHarga whereBahanId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RiwayatHarga whereHargaBaru($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RiwayatHarga whereHargaLama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RiwayatHarga whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RiwayatHarga whereUpdatedAt($value)
 */
	class RiwayatHarga extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $nama_satuan
 * @property string $simbol
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\BahanBaku> $bahanBaku
 * @property-read int|null $bahan_baku_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\DetailResep> $detailReseps
 * @property-read int|null $detail_reseps_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Satuan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Satuan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Satuan query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Satuan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Satuan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Satuan whereNamaSatuan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Satuan whereSimbol($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Satuan whereUpdatedAt($value)
 */
	class Satuan extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $username
 * @property string $email
 * @property string|null $phone
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string $role
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\FavoritResep> $favoritResep
 * @property-read int|null $favorit_resep_count
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PenilaianResep> $penilaianDiberikan
 * @property-read int|null $penilaian_diberikan_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Resep> $reseps
 * @property-read int|null $reseps_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUsername($value)
 */
	class User extends \Eloquent {}
}

