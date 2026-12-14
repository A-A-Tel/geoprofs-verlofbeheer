import { createPortal } from 'react-dom';
import { useEcho } from '@laravel/echo-react';
import { useTypedPage } from '@/hooks/typedPage';
import { LeaveNotification, ManagerLeaveNotification } from '@/types';

export function NotificationReceiver() {

    const { props } = useTypedPage();

    const userId = props.auth?.user.user_id;

    if (userId != null) {
        const { channel } = useEcho(
            `notifications.${userId}`,
            'LeaveAction',
            (payload: LeaveNotification|ManagerLeaveNotification) => {
                console.log(JSON.stringify(payload));
            });
    }


    return (
        createPortal(
            <>

            </>
            , document.body
        )
    )
}
