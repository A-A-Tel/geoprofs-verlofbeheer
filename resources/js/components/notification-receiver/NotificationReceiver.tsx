import { NotificationList } from '@/components/notification';
import { NotificationEntryProps } from '@/components/notification/NotificationEntry';
import { useTypedPage } from '@/hooks/typedPage';
import { show } from '@/routes/leaves';
import { LeaveNotification, LeaveNotificationType, ManagerLeaveNotification } from '@/types';
import { useEcho } from '@laravel/echo-react';
import { useState } from 'react';
import { createPortal } from 'react-dom';

export function NotificationReceiver() {
    const [notifications, setNotifications] = useState<NotificationEntryProps[]>([]);

    const { props } = useTypedPage();

    const userId = props.auth?.user.user_id;

    useEcho(`notifications.${userId}`, 'LeaveAction', (payload: LeaveNotification | ManagerLeaveNotification) => {
        if (payload.type === LeaveNotificationType.Created || payload.type === LeaveNotificationType.Forwarded) {
            setNotifications([
                ...notifications,
                {
                    key: Date.now(),
                    message: 'Er is een verlofaanvraag ' + (payload.type === LeaveNotificationType.Created ? 'aangemaakt' : 'doorgezet') + '!',
                    route: show(payload.leave_id),
                },
            ]);
        } else {
            setNotifications([
                ...notifications,
                {
                    key: Date.now(),
                    message: 'Je verlofaanvraag is behandeld!',
                },
            ]);
        }
    });

    return createPortal(
        <>
            <NotificationList entries={notifications} />
        </>,
        document.body,
    );
}
