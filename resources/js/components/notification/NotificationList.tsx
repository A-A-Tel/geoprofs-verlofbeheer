import { NotificationEntry, NotificationEntryProps } from '@/components/notification/NotificationEntry';

export type NotificationListProps = {
    entries: NotificationEntryProps[];
};

export function NotificationList({ entries }: NotificationListProps) {
    return (
        <div className={'pointer-events-none absolute top-0 left-0 flex h-screen w-screen items-start justify-end overflow-hidden'}>
            <div className={'m-6 mt-17 flex h-full w-1/2 flex-col gap-3 md:mt-5 md:w-1/6'}>
                {entries.map((entry) => (
                    <NotificationEntry {...entry} key={entry.id} />
                ))}
            </div>
        </div>
    );
}
