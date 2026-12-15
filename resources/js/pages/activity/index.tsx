import { ActivityModal } from '@/components/activity-modal/ActivityModal';
import { Pagination } from '@/components/pagination/Pagination';
import { Sidebar } from '@/components/sidebar';
import { Activity, PaginatedResponse } from '@/types';
import { useEffect } from 'react';

type ActivityIndexProps = {
    activities: PaginatedResponse<Activity>;
};

export default function Index({ activities }: ActivityIndexProps) {
    useEffect(() => {
        const previous = document.body.style.overflowX;
        document.body.style.overflowX = 'hidden';

        return () => {
            document.body.style.overflowX = previous;
        };
    }, []);

    return (
        <Sidebar>
            <div className="flex w-full flex-col p-8">
                <ActivityModal activities={activities.data} />
                <Pagination links={activities.links} />
            </div>
        </Sidebar>
    );
}
