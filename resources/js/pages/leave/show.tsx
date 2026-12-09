import { LeaveReviewModal } from '@/components/leave/leave-review-modal';
import { Sidebar } from '@/components/sidebar';
import { Leave } from '@/types';

type LeaveOverviewProps = {
    leave: Leave;
};

export default function LeaveOverview({ leave }: LeaveOverviewProps) {
    return (
        <>
            <Sidebar>
                <LeaveReviewModal key="leave-review-modal" leave={leave} />
            </Sidebar>
        </>
    );
}
