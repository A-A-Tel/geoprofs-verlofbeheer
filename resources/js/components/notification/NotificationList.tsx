import { NotificationEntry } from '@/components/notification/NotificationEntry';
import { createPortal } from 'react-dom';

export function NotificationList() {
    return createPortal(
        <div className={'pointer-events-none absolute top-0 left-0 flex h-screen w-screen items-start justify-end overflow-hidden'}>
            <div className={'m-6 mt-17 flex h-full w-1/2 flex-col gap-3 md:mt-5 md:w-1/6'}>
                <NotificationEntry message={'Testbericht Testbericht Testbericht Testbericht'} />
                <NotificationEntry message={'Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo Hallo'} />
            </div>
        </div>,
        document.body,
    );
}
export class NotificationItem {}
