<?php

// namespace App\Policies;

// use App\Models\Resolution;
// use App\Models\User;
// use Illuminate\Auth\Access\Response;

// class ResolutionPolicy
// {
//     public function before(User $user, string $ability):?bool
//     {
//         return $user->role === 'admin' ? true : null;
//     }
//     public function viewAny(User $user): Response
//     {
//         return Response::allow();
//     }
//     public function view(User $user, Resolution $resolution): Response
//     {
//         return Response::allow();
//     }
//    public function create(User $user): Response
//     {
//         return $user->canDo('resolution.create')
//             ? Response::allow()
//             : Response::deny();
//     }

//     public function update(User $user): Response
//     {
//         return $user->canDo('resolution.update')
//             ? Response::allow()
//             : Response::deny();
//     }

//     public function delete(User $user): Response
//     {
//         return $user->canDo('resolution.delete')
//             ? Response::allow()
//             : Response::deny();
//     }

// }

namespace App\Policies;

use App\Models\Resolution;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ResolutionPolicy
{
    public function viewAny(User $user): Response
    {
        return Response::allow();
    }

    public function view(User $user, Resolution $resolution): Response
    {
        return Response::allow();
    }

    public function create(User $user): Response
    {
        return $user->isAdmin() 
            ? Response::allow() 
            : Response::deny('Nem jogosult közgyűlési határozat létrehozására.');
    }

    public function vote(User $user, Resolution $resolution): Response
    {
        // Számvizsgáló nem szavazhat (HasRole trait-ben van definiálva)
        if (! $user->canVote()) {
            return Response::deny('Ez a szerepkör nem jogosult szavazásra.');
        }

        // Egy felhasználó csak egyszer szavazhat egy határozatra
        $alreadyVoted = $resolution->votes()->where('user_id', $user->id)->exists();
        if ($alreadyVoted) {
            return Response::deny('Erre a határozatra már leadta a szavazatát.');
        }

        return Response::allow();
    }
}