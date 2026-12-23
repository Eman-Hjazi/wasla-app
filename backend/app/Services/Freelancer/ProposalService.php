<?php

namespace App\Services\Freelancer;

use App\Enums\ProjectStatus;
use App\Enums\ProposalStatus;
use App\Models\Project;
use App\Models\Proposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProposalService implements ProposalServiceInterface
{
    /**
     * إنشاء عرض جديد (Proposal)
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int   $freelancerId
     * @param  int   $projectId
     * @return Proposal
     *
     * @throws \Exception إذا تمت محاولة التقديم مرتين
     */
    public function createProposal(Request $request, int $freelancerId, int $projectId): Proposal
    {

        $alreadyApplied = Proposal::where('project_id', $projectId)
            ->where('freelancer_profile_id', $freelancerId)
            ->exists();

        if ($alreadyApplied) {
            throw new \Exception('You have already applied to this project.');
        }


        $attachmentPath = $request->hasFile('attachment')
            ? $this->storeAttachment($request->file('attachment'), $freelancerId)
            : null;


        $data = $request->validated();
        $data['project_id'] = $projectId;
        $data['freelancer_profile_id'] = $freelancerId;
        $data['attachment'] = $attachmentPath;


        return Proposal::create($data);
    }

    /**
     *
     *
     * @param  Proposal $proposal
     * @param  array    $data
     * @return Proposal
     */
    public function updateProposal(Proposal $proposal, array $data): Proposal
    {
        // حفظ المرفق الجديد وحذف القديم
        if (isset($data['attachment'])) {
            $oldAttachment = $proposal->attachment;
            $data['attachment'] = $this->storeAttachment($data['attachment'], $proposal->freelancer_profile_id);

            if ($oldAttachment) {
                Storage::disk('public')->delete($oldAttachment);
            }
        }

        $proposal->update($data);

        return $proposal;
    }

    /**
     * قبول العرض: تعيين الفريلانسر على المشروع ورفض باقي العروض.
     * كل الخطوات تنجح معًا أو تُلغى معًا.
     *
     * @return bool false إذا تمت معالجة العرض أو المشروع من قبل
     */
    public function acceptProposal(Proposal $proposal): bool
    {
        return DB::transaction(function () use ($proposal) {
            // قفل المشروع حتى لا يُقبل عرضان بنفس اللحظة
            $project = Project::lockForUpdate()->find($proposal->project_id);
            $proposal->refresh();

            if ($project->status !== ProjectStatus::Open || $proposal->status !== ProposalStatus::Pending) {
                return false;
            }

            $proposal->update(['status' => ProposalStatus::Accepted]);

            $project->update([
                'freelancer_profile_id' => $proposal->freelancer_profile_id,
                'status' => ProjectStatus::InProgress,
            ]);

            $project->proposals()
                ->whereKeyNot($proposal->id)
                ->update(['status' => ProposalStatus::Rejected]);

            $proposal->setRelation('project', $project);

            return true;
        });
    }

    /**
     *
     *
     * @param  Proposal $proposal
     * @return void
     */
    public function deleteProposal(Proposal $proposal): void
    {
        $proposal->delete();
    }

    /**
     *
     *
     * @param  \Illuminate\Http\UploadedFile  $file
     * @param  int  $freelancerId
     * @return string|null
     */
    protected function storeAttachment($file, int $freelancerId): ?string
    {
        $filename = time() . '_' . $file->getClientOriginalName();

        return $file->storeAs("attachments/{$freelancerId}", $filename, 'public');
    }
}
