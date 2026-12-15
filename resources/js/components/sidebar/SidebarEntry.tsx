import { useTypedPage } from '@/hooks/typedPage';
import { Method } from '@/types';
import { RouteDefinition } from '@/wayfinder';
import { Link } from '@inertiajs/react';
import SvgIcon from '@mui/material/SvgIcon';

export type SidebarEntryProps = {
    routeDefinition: RouteDefinition<Method>;
    icon: typeof SvgIcon;
    label: string;
    notifierCount?: number;
};

export function SidebarEntry({ routeDefinition, icon: Icon, label, notifierCount }: SidebarEntryProps) {
    const { url } = useTypedPage();

    const isActive = url === routeDefinition.url;

    console.log(JSON.stringify(notifierCount && notifierCount > 0));
    return (
        <Link
            href={routeDefinition}
            className={`mx-2 flex h-12 cursor-pointer items-center gap-2 rounded-xl p-3 font-bold whitespace-nowrap transition-colors ${
                isActive ? 'bg-primary text-accent' : 'text-text-primary hover:bg-primary hover:text-accent'
            } `}
        >
            <div className="relative">
                <Icon fontSize="large" />
                {notifierCount != null && notifierCount > 0 && (
                    <span className="text-text-primary absolute -top-2 -right-2 rounded-full bg-red-500 px-2 text-base">{notifierCount}</span>
                )}
            </div>

            <div className={'hidden font-bold md:block'}>{label}</div>
        </Link>
    );
}
