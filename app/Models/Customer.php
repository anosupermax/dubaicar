<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'full_name', 'phone', 'email', 'address', 'state', 'lga',
        'id_type', 'id_number', 'id_document_path', 'proof_of_address_path',
        'guarantor_name', 'guarantor_phone', 'guarantor_address', 'guarantor_id_path',
        'notes', 'created_by',
    ];

    public function vehicles() { return $this->hasMany(Vehicle::class); }
    public function jobCards() { return $this->hasMany(JobCard::class); }
    public function payments() { return $this->hasMany(Payment::class); }
    public function financingAgreements() { return $this->hasMany(FinancingAgreement::class); }
    public function warranties() { return $this->hasMany(Warranty::class); }
    public function returnJobs() { return $this->hasMany(ReturnJob::class); }
    public function documents() { return $this->hasMany(CustomerDocument::class); }
    public function vehicleSales() { return $this->hasMany(VehicleSale::class, 'buyer_customer_id'); }
}
