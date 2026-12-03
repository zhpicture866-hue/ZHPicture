<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CrmScript extends Model
{
    // Urutan tahapan yang disarankan; tahapan lain boleh diketik bebas
    public const STAGES = ['INTERAKSI', 'LEADS', 'FU LEADS', 'PROSPEK', 'INFO RESERVASI', 'RESERVASI', 'FL', 'SURVEY', 'REVIEW', 'AFTER SALES',
        'FU H+1', 'FU H+7', 'FU H+30', 'FU H+90', 'FU H+360', 'REAKTIVASI',
        'FAQ NAMA', 'FAQ HARGA', 'FAQ RESPON', 'FAQ FU/SIBUK', 'FAQ LOKASI', 'FAQ JAM OPERASIONAL', 'FAQ CEK STOK'];

    public const LEVELS = ['Lead', 'Prospek', 'New Customer', 'Silver', 'Gold', 'Platinum'];

protected $fillable = ['loyalty_level', 'stage', 'mode', 'title', 'body', 'is_active'];
    protected $table = 'zhpicture.crm_scripts';
    protected $casts = ['is_active' => 'boolean'];
}
