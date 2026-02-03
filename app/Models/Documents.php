<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Documents extends Model
{
    use HasFactory;

    protected $table = 'documents';

    protected $fillable = [
        'referenceNo',
        'user_id',
        'senderOffice_id',
        'receiverOffice_id',
        'docType',
        'email',
        'doc_classification_id',
        'title',
        'description',
        'status',
    ];

    // Define relationships
    public function senderOffice()
    {
        return $this->belongsTo(Offices::class, 'senderOffice_id');
    }

    public function receiverOffice()
    {
        return $this->belongsTo(Offices::class, 'receiverOffice_id');
    }

    public function documentType()
    {
        return $this->belongsTo(DocumentType::class, 'docType');
    }

    public function documentClass()
    {
        return $this->belongsTo(DocumentClassification::class, 'doc_classification_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function trackingHistory()
    {
        return $this->hasMany(TrackingHistory::class, 'referenceNo', 'referenceNo');
    }

    // Query optimization scopes
    /**
     * Scope to load all commonly needed relationships
     */
    public function scopeWithDetails($query)
    {
        return $query->with([
            'senderOffice:id,officeName',
            'receiverOffice:id,officeName',
            'documentType:id,docType',
            'documentClass:id,name',
            'user:id,name,email',
        ]);
    }

    /**
     * Scope to get documents by status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope to get circulating documents (status = 1)
     */
    public function scopeCirculating($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Scope to get approved documents (status = 12)
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 12);
    }

    /**
     * Scope to get documents by user
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope to order by latest
     */
    public function scopeLatestFirst($query)
    {
        return $query->latest('created_at');
    }
}
