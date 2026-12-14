import { Sidebar } from '@/components/sidebar';
import { Activity, PaginatedResponse } from '@/types';

type ActivityIndexProps = {
    activities: PaginatedResponse<Activity>;
};

export default function Index({ activities }: ActivityIndexProps) {
    console.log(activities.current_page);
    return (
        <>
            <Sidebar>Pagina</Sidebar>
        </>
    );
}
