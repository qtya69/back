<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

use App\Models\Resolution;
use App\Models\Vote;
use App\Services\VoteService;
use Illuminate\Support\Facades\Gate;

class VoteController extends Controller
{
    use ApiResponse;
    public function __construct(
        protected VoteService $service
    ) {}

    public function store(Request $request, Resolution $resolution)
    {
        // $this->authorize('vote', $resolution);

        Gate::authorize('vote', $resolution);

        $validated = $request->validate([
            'vote' => 'required|in:yes,no,abstain',
        ]);

        Vote::create([
            'user_id' => auth()->id(),
            'resolution_id' => $resolution->id,
            'vote' => $validated['vote'],
        ]);

        return response()->json([
            'message' => 'Szavazat rögzítve.'
        ], 201);
    }

    public function result(Resolution $resolution, VoteService $voteService)
    {
        return response()->json(
            $voteService->calculateResult($resolution)
        );
    
        // return $this->service->vote(
        //     auth()->user(),
        //     $resolution,
        //     $request->vote
        // );
    }

    // public function result(Resolution $resolution)
    // {
    //     return $this->created(
    //         $this->service->calculateResult($resolution),
    //         "Szavazás eredmények"
    //     );
    // }
}
