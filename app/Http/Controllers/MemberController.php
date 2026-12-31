<?php

namespace App\Http\Controllers;

class MemberController extends Controller
{
    // crud functions for members

    public function index()
    {
        $members = [
            ['first_name' => 'josh',
                'last_name' => 'Mvula',
                'Phone_number' => '0971234567',
            ],
            ['first_name' => 'Alice',
                'last_name' => 'Johnson',
                'Phone_number' => '0971234568',
            ],
            ['first_name' => 'Bob',
                'last_name' => 'Smith',
                'Phone_number' => '0971234569',
            ],
            ['first_name' => 'Charlie',
                'last_name' => 'Brown',
                'Phone_number' => '0971234570',
            ],
            ['first_name' => 'Diana',
                'last_name' => 'Wilson',
                'Phone_number' => '0971234571',
            ],

        ];

        return view('members.index', compact('members'));
    }
}
