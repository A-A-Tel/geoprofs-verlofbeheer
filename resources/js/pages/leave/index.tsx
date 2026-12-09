import { InfoPopup } from '@/components/info-popup/InfoPopup';
import { LeaveList } from '@/components/leave/leave-list';
import { Sidebar } from '@/components/sidebar';
import { useTypedPage } from '@/hooks/typedPage';
import { Action, Leave, Status } from '@/types';
import { router } from '@inertiajs/react';

type LeaveOverviewProps = {
    leaves: Leave[];
};

function getCustomActionMessage(action: Action | null): string {
    switch (action) {
        case 'store':
            return 'doorgezet';
        case 'update':
            return 'goedgekeurd';
        case 'destroy':
            return 'afgekeurd';
        default:
            return 'behandeld';
    }
}

export default function Index({ leaves }: LeaveOverviewProps) {
    const { url } = useTypedPage();

    const currentUrl = new URL(url, location.origin);
    const status = currentUrl.searchParams.get('status') as Status | null;
    const action = currentUrl.searchParams.get('action') as Action | null;

    const closePopup = () => {
        const nextUrl = new URL(currentUrl);
        nextUrl.searchParams.delete('status');
        nextUrl.searchParams.delete('action');

        router.replace({
            url: nextUrl.pathname + nextUrl.search,
            preserveState: true,
            preserveScroll: true,
        });
    };

    return (
        <>
            <InfoPopup
                title="Gelukt!"
                content={`Verlofaanvraag ${getCustomActionMessage(action)}.`}
                isOpen={status === 'success'}
                onClose={closePopup}
            />
            <Sidebar>
                <LeaveList key="leave-list" leaves={leaves} />
            </Sidebar>
        </>
    );
}
