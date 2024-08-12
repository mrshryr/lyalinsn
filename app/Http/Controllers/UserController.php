<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\SomeRepository;


class UserController extends Controller
{
    protected $SomeRepository;

    public function __construct(SomeRepository $SomeRepository)
    {
        $this->SomeRepository = $SomeRepository;
    }

    public function index()
    {
        $users = $this->SomeRepository->all();
        return view('users.index', compact('users'));
    }
}
