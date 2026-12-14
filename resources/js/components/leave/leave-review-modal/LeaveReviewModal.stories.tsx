import { authTemplate, enumControl } from '@/helpers/storybook';
import { RoleLevel, type Leave } from '@/types';
import type { Meta, StoryObj } from '@storybook/react-vite';
import { InertiaMockProvider } from '../../../../../.storybook/mocks/inertia';
import { LeaveReviewModal, type LeaveRequestOverviewProps } from './LeaveReviewModal';

const makeLeave = (id: number, type: string, first_name: string, last_name: string, start_on: string, end_on: string | null, reason: string): Leave =>
    ({
        id,
        type: { id: 1, name: type },
        requester: { id, data: { first_name, last_name } },
        start_on,
        end_on,
        reason,
    }) as Leave;

type LeaveReviewModalStoryArgs = LeaveRequestOverviewProps & {
    role: RoleLevel;
};

const meta: Meta<LeaveReviewModalStoryArgs> = {
    title: 'Leaves/LeaveReviewModal',
    component: LeaveReviewModal,
    parameters: {
        layout: 'padded',
    },
    argTypes: {
        role: enumControl(RoleLevel),
    },
    args: {
        leave: makeLeave(1, 'Ziek', 'Regu', 'Larjoe', '2026-12-21 00:00:00', '2026-12-24 00:00:00', 'Ziek!!!'),
        role: RoleLevel.Manager,
    },
    decorators: [
        (Story, { args }) => (
            <InertiaMockProvider value={{ props: { auth: authTemplate(args.role) } }}>
                <Story />
            </InertiaMockProvider>
        ),
    ],
    render: ({ leave }) => <LeaveReviewModal leave={leave} />,
};

export default meta;
type Story = StoryObj<LeaveReviewModalStoryArgs>;

export const Default: Story = {};
