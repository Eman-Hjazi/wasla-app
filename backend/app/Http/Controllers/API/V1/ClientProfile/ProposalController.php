<?php

namespace App\Http\Controllers\API\V1\ClientProfile;

use App\Models\Proposal;
use App\Http\Traits\ApiResponse;
use App\Http\Controllers\Controller;
use App\Services\Freelancer\ProposalServiceInterface;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ProposalController extends Controller
{
    use ApiResponse, AuthorizesRequests;

    public function __construct(protected ProposalServiceInterface $proposalService) {}

    public function acceptProposal(Proposal $proposal)
    {
        $this->authorize('accept', $proposal);

        if (! $this->proposalService->acceptProposal($proposal)) {
            return $this->errorResponse('Proposal already processed', 400);
        }

        return $this->successResponse($proposal, 'Proposal accepted and project updated');
    }
}
