import { LeaveList } from '@/components/leave/leave-list';
import { Sidebar } from '@/components/sidebar';
import { Action, Leave, Status } from '@/types';
import { useEffect, useState } from 'react';
import { InfoPopup, InfoPopupData } from '@/components/info-popup/InfoPopup';
import { useTypedPage } from '@/hooks/typedPage';
import { serializeAction } from '@/helpers/serializationHelpers';

type LeaveOverviewProps = {
    leaves: Leave[];
};

function getCustomActionMessage(action: Action|null): string {
    switch (action) {
        case 'store': return 'doorgezet';
        case 'update': return 'goedgekeurd';
        case 'destroy': return 'afgekeurd';
        default: return 'behandeld';
    }
}

export default function Index({ leaves }: LeaveOverviewProps) {
    const [popup, setPopup] = useState<InfoPopupData>({ content: '', title: '', isOpen: false });

    const { url } = useTypedPage();

    const urlParams = new URL(url, location.origin);
    const status = urlParams.searchParams.get('status') as Status | null;
    const action = urlParams.searchParams.get('action') as Action | null;

    useEffect(() => {
        if (status === 'success') {
            const actionMessage = getCustomActionMessage(action);

            setPopup({
                title: 'Gelukt!',
                content: `Verlofaanvraag ${actionMessage}`,
                isOpen: true,
            });
        }
    }, [action, status]);

    const closePopup = () => {
        setPopup((popup) => ({
            ...popup,
            isOpen: false,
        }));
    };
    return (
        <>
            <InfoPopup title={popup.title} content={popup.content} isOpen={popup.isOpen} onClose={closePopup} />
            <Sidebar children={[<LeaveList key="leave-list" leaves={leaves} />]} />
        </>
    );
}
