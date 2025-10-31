<?php

namespace App\Services;

use App\Helpers\ApiResponse;
use App\Models\Customer;

class CustomerService
{
    public function getAll()
    {
        return Customer::orderByDesc('id')->get();
    }
    public function getById($id)
    {
        return Customer::find($id);
    }
    public function create(array $data)
    {
        return Customer::create($data);
    }
    public function update($id, array $data)
    {
        $customer = Customer::find($id);
        if (!$customer) {
            return false;
        }
        $customer->update($data);
        return $customer;
    }

    public function delete($id)
    {
        $customer = Customer::find($id);
        if (!$customer) {
            return false;
        }
        return  $customer->delete();;
    }
}
