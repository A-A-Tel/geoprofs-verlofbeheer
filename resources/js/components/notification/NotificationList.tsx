import { NotificationEntry } from '@/components/notification/NotificationEntry';
import { createPortal } from 'react-dom';

export type NotificationProps = {
    visibleCallback: (setVisible: (state: boolean) => void) => void;
};

export function NotificationList({ visibleCallback }: NotificationProps) {
    return createPortal(
        <div className={'pointer-events-none absolute top-0 left-0 flex h-screen w-screen items-start justify-end overflow-hidden'}>
            <div className={'m-6 mt-17 flex h-full w-1/2 flex-col gap-3 md:mt-5 md:w-1/6'}>
                <NotificationEntry visibleCallback={visibleCallback} />
                <NotificationEntry visibleCallback={visibleCallback} />
                <NotificationEntry visibleCallback={visibleCallback} />
                <NotificationEntry visibleCallback={visibleCallback} />
                <NotificationEntry visibleCallback={visibleCallback} />
            </div>
        </div>,
        document.body,
    );
}
export class NotificationItem {}
