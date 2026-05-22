<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToTenant;

class FaturaFornecedor extends Model
{
    use BelongsToTenant;

    protected $table = 'faturas_fornecedor';

    protected $fillable = [
        'numero',
        'data_fatura',
        'data_vencimento',
        'fornecedor_id',
        'encomenda_fornecedor_id',
        'valor_total',
        'documento',
        'comprovativo',
        'estado',
        'tenant_id',
    ];

    public function fornecedor()
    {
        return $this->belongsTo(Entidade::class, 'fornecedor_id');
    }
}
