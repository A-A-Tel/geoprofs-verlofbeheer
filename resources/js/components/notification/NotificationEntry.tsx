import { Method } from '@/types';
import { RouteDefinition } from '@/wayfinder';
import { Link } from '@inertiajs/react';
import { useState } from 'react';

export type NotificationEntryProps = {
    key: number;
    message: string;
    route?: RouteDefinition<Method>;
};

export function NotificationEntry({ message, route }: NotificationEntryProps) {
    const [visible, setVisible] = useState(true);

    if (!visible) return null;

    return (
        <Link
            href={route}
            className={`bg-primary-light pointer-events-auto block h-1/8 rounded-2xl border-3 shadow-xl/30 drop-shadow-md transition-opacity ${visible ? 'opacity-100' : 'opacity-0'}`}
        >
            <div className={'text-text-primary relative h-6/7 p-3'}>
                <div className={'bg-accent absolute -top-1 -left-1 h-4.25 w-4.25 animate-ping rounded-full opacity-60'}></div>
                <div className={'bg-accent absolute -top-1 -left-1 h-4 w-4 rounded-full'}></div>
                <p data-testid="notification-message" className={'line-clamp-2'}>
                    {message}
                </p>
            </div>

            <div className={'h-1/7 overflow-hidden rounded-b-[calc(1rem-3px)]'}>
                <div
                    data-testid="notification-progress"
                    className={'bg-primary animate-shrink-left h-full w-full origin-left'}
                    onAnimationEnd={() => setVisible(false)}
                ></div>
            </div>
        </Link>
    );
}
