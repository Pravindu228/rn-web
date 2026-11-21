<?php

namespace App\Http\Controllers;

use App\Models\HappyCustomer;
use Illuminate\Routing\Controller;

class HappyCustomerController extends Controller
{
    /**
     * Display all happy customer stories / deliver photos.
     */
    public function index()
    {
        $customers = HappyCustomer::active()->paginate(16);

        return view('happy-customers.index', compact('customers'));
    }
}
