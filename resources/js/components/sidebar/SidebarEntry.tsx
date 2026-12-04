import { useTypedPage } from '@/hooks/typedPage';
import { Method } from '@/types';
import { RouteDefinition } from '@/wayfinder';
import { Link } from '@inertiajs/react';
import SvgIcon from '@mui/material/SvgIcon';

export type SidebarEntryProps = {
    routeDefinition: RouteDefinition<Method>;
    icon: typeof SvgIcon;
    label: string;
};

export function SidebarEntry({ routeDefinition, icon: Icon, label }: SidebarEntryProps) {
    const { url } = useTypedPage();

    const isActive = url === routeDefinition.url;
    return (
        <Link
            href={routeDefinition}
            className={`mx-2 flex h-12 cursor-pointer items-center gap-2 rounded-xl p-3 font-bold whitespace-nowrap transition-colors ${
                isActive ? 'bg-primary text-accent' : 'text-text-primary hover:bg-primary hover:text-accent'
            } `}
        >
            <Icon fontSize="large" />
            <div className={'hidden font-bold md:block'}>{label}</div>
        </Link>
    );
}
