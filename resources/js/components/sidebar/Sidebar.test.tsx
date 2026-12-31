import { getFilteredEntries } from '@/helpers/roleHelpers';
import { authTemplate } from '@/helpers/storybook';
import { Auth, RoleLevel } from '@/types';
import '@testing-library/jest-dom/vitest';
import { render, screen } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
import { InertiaMockProvider } from '../../../../.storybook/mocks/inertia';
import { Sidebar } from './Sidebar';

vi.mock('@/routes/', async (importOriginal) => {
    const actual = (await importOriginal()) as { url: string; method: string }[];

    return {
        ...actual,
        logout: () => ({
            url: '/logout',
            method: 'post',
        }),
    };
});

function renderSidebar(role: RoleLevel, children = 'Test page content'): Auth {
    const auth = authTemplate(role);

    render(
        <InertiaMockProvider value={{ props: { auth: auth } }}>
            <Sidebar>{children}</Sidebar>
        </InertiaMockProvider>,
    );

    return auth;
}

describe('Sidebar', () => {
    it('renders its children', () => {
        renderSidebar(RoleLevel.Employee, 'Hello world');

        expect(screen.getByText('Hello world')).toBeInTheDocument();
    });

    it('renders the application name', () => {
        renderSidebar(RoleLevel.Employee);

        expect(screen.getByText('GeoProfs')).toBeInTheDocument();
    });

    it('renders the logout entry', () => {
        renderSidebar(RoleLevel.Employee);

        expect(screen.getByText('Uitloggen')).toBeInTheDocument();
    });

    it.each([RoleLevel.Employee, RoleLevel.Manager, RoleLevel.DepartmentManager, RoleLevel.OfficeManager, RoleLevel.Administrator])(
        'renders the correct entries for role %s',
        (role) => {
            const auth = renderSidebar(role);

            const expectedEntries = getFilteredEntries(auth.role);

            for (const entry of expectedEntries) {
                expect(screen.getByText(entry.label)).toBeInTheDocument();
            }
        },
    );

    it('does not render entries belonging to other roles', () => {
        const auth = renderSidebar(RoleLevel.Employee);

        const employeeEntries = getFilteredEntries(auth.role);

        const allEntries = Object.values(RoleLevel)
            .filter((role): role is RoleLevel => typeof role === 'number')
            .flatMap(() => getFilteredEntries(auth.role));

        const employeeLabels = new Set(employeeEntries.map((entry) => entry.label));

        const exclusiveEntries = allEntries.filter((entry) => !employeeLabels.has(entry.label));

        for (const entry of exclusiveEntries) {
            expect(screen.queryByText(entry.label)).not.toBeInTheDocument();
        }
    });
});
