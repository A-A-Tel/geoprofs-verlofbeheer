import { useTypedPage } from '@/hooks/typedPage';
import { LeaveNotification, ManagerLeaveNotification } from '@/types';
import { useEcho } from '@laravel/echo-react';
import { createPortal } from 'react-dom';

export function NotificationReceiver() {
    const { props } = useTypedPage();

    const userId = props.auth?.user.user_id;

    useEcho(`notifications.${userId}`, 'LeaveAction', (payload: LeaveNotification | ManagerLeaveNotification) => {
        console.log(JSON.stringify(payload));
    });

    return createPortal(<></>, document.body);
}
