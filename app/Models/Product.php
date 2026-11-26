<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @var string */
    protected $table = 'products';

    /** @var string */
    protected $primaryKey = 'id_product';

    /** @var list<string> */
    protected $fillable = [
        'name_product',
        'stock_product',
        'price_product',
        'desc_product',
        'id_category',
    ];
}
