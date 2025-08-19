<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'productName',
        'pageTitle',
        'oldPrice',
        'newPrice',
        'whatsappNumber',
        'videoUrl',
        'image1',
        'image2',
        'image3',
        'offer1Text',
        'offer1Value',
        'offer2Text',
        'offer2Value',
    ];
}