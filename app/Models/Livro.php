<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Livro extends Model
{
    protected $table = 'Livros';
    protected $fillable = ['titulo', 'autor', 'isbn', 'editora', 'ano_publicacao'];
}