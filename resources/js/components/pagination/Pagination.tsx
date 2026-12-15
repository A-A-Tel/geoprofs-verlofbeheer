import { Link } from '@inertiajs/react';

export type PaginationLink = {
    url: string | null;
    label: string;
    active: boolean;
};

export type PaginationProps = {
    links: PaginationLink[];
};

function cleanLabel(label: string) {
    return label.replace('&laquo; Previous', '←').replace('Next &raquo;', '→').replace('pagination.previous', '←').replace('pagination.next', '→');
}

export function Pagination({ links }: PaginationProps) {
    if (links.length <= 3) return null;

    const items = links.map((link, position) => ({ ...link, id: `${position}-${link.label}` }));

    return (
        <nav className="flex flex-wrap items-center justify-center gap-2 p-5">
            {items.map((link) =>
                link.url === null ? (
                    <span key={link.id} className="text-text-secondary rounded-md px-3 py-1 opacity-50">
                        {cleanLabel(link.label)}
                    </span>
                ) : (
                    <Link
                        key={link.id}
                        href={link.url}
                        preserveScroll
                        preserveState
                        className={`border-text-secondary rounded-md border-2 px-3 py-1 font-bold ${
                            link.active ? 'bg-secondary text-text-primary' : 'bg-primary-light text-text-primary'
                        }`}
                    >
                        {cleanLabel(link.label)}
                    </Link>
                ),
            )}
        </nav>
    );
}
