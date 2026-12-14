import { ActivityModal } from '@/components/activity-modal/ActivityModal';
import { Pagination } from '@/components/pagination/Pagination';
import { Sidebar } from '@/components/sidebar';
import { Activity, PaginatedResponse } from '@/types';

type ActivityIndexProps = {
    activities: PaginatedResponse<Activity>;
};

export default function Index({ activities }: ActivityIndexProps) {
    console.log(activities.data[0]);
    return (
        <Sidebar>
            <div className="flex flex-col p-8">
                <ActivityModal activities={activities.data} />
                <Pagination links={activities.links} />
            </div>
        </Sidebar>
    );
}
