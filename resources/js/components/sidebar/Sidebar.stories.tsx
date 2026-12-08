import { authTemplate, enumControl } from '@/helpers/storybook';
import { RoleLevel } from '@/types';
import type { Meta, StoryObj } from '@storybook/react-vite';
import { InertiaMockProvider } from '../../../../.storybook/mocks/inertia'; // adjust path
import { Sidebar, type SidebarProps } from './Sidebar';

type SidebarStoryArgs = SidebarProps & {
    role: RoleLevel;
};

const meta: Meta<SidebarStoryArgs> = {
    title: 'Layout/Sidebar',
    component: Sidebar,
    parameters: {
        layout: 'fullscreen',
    },
    argTypes: {
        children: { control: 'text' },
        role: enumControl(RoleLevel),
    },
    args: {
        children: 'Main page content preview',
    },
    decorators: [
        (Story, { args }) => (
            <InertiaMockProvider value={{ props: { auth: authTemplate(args.role) } }}>
                <Story />
            </InertiaMockProvider>
        ),
    ],
    render: ({ children }) => <Sidebar>{children}</Sidebar>,
};

export default meta;
type Story = StoryObj<SidebarStoryArgs>;

export const Employee: Story = { args: { role: RoleLevel.Employee } };
export const Manager: Story = { args: { role: RoleLevel.Manager } };
export const DepartmentManager: Story = { args: { role: RoleLevel.DepartmentManager } };
export const OfficeManager: Story = { args: { role: RoleLevel.OfficeManager } };
export const Administrator: Story = { args: { role: RoleLevel.Administrator } };
