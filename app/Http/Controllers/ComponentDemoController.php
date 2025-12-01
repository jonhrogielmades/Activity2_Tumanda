<?php

namespace App\Http\Controllers;

use App\Services\GreetingService;
use App\Services\MathService;
use App\Services\InfoService;
use App\Services\LoggerService;

class ComponentDemoController extends Controller
{
    protected $greet;
    protected $math;
    protected $info;

    public function __construct(
        GreetingService $greet,
        MathService $math,
        InfoService $info
    ) {
        $this->greet = $greet;
        $this->math = $math;
        $this->info = $info;
    }

    public function show()
    {
        return response()->json([
            "greeting" => $this->greet->sayHello("Student"),
            "sum" => $this->math->add(5, 7),
            "info" => $this->info->getInfo(),
        ]);
    }
}
