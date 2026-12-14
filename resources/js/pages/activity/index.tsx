import { Sidebar } from '@/components/sidebar';
import { Activity, PaginatedResponse } from '@/types';

type ActivityIndexProps = {
    activities: PaginatedResponse<Activity>
}

export default function Index({ activities }: ActivityIndexProps) {
    return <>
        <Sidebar>
            Pagina
        </Sidebar>
    </>
}
