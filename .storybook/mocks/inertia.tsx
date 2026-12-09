import React, { createContext, useContext, useRef, useState } from 'react';
import { fn } from 'storybook/test';

type Method = 'get' | 'post' | 'put' | 'patch' | 'delete';
type RouteDefinition = { url: string; method: Method }; // Wayfinder
type Target = string | RouteDefinition;
type Data = Record<string, any>;

// As in Inertia, a route definition's method wins over a `method` prop
function resolve(target: Target = '', method: Method = 'get'): RouteDefinition {
    return typeof target === 'string'
        ? { url: target, method: method.toLowerCase() as Method }
        : { url: target.url, method: target.method };
}

function omit(props: Data, keys: string[]) {
    return Object.fromEntries(Object.entries(props).filter(([k]) => !keys.includes(k)));
}

// Inertia-only props that must not end up on DOM elements
const VISIT_PROPS = [
    'data', 'headers', 'replace', 'preserveScroll', 'preserveState', 'preserveUrl',
    'only', 'except', 'async', 'prefetch', 'cacheFor', 'cacheTags', 'viewTransition',
    'queryStringArrayFormat', 'errorBag', 'showProgress', 'invalidateCacheTags',
    'onCancelToken', 'onBefore', 'onStart', 'onProgress', 'onFinish', 'onCancel',
    'onSuccess', 'onError', 'onPrefetching', 'onPrefetched',
];

/* ---------- router (calls show up in the Actions panel) ---------- */

const visit = fn((_url: string, _options?: Data) => {}).mockName('router.visit');

const send = (target: Target, options: Data = {}) => {
    const { url, method } = resolve(target, options.method);
    visit(url, { ...options, method });
};

const verb = (method: Method) => (target: Target, data?: Data, options?: Data) =>
    send(target, { ...options, method, data });

export const router = {
    visit: send,
    get: verb('get'),
    post: verb('post'),
    put: verb('put'),
    patch: verb('patch'),
    delete: (target: Target, options?: Data) => send(target, { ...options, method: 'delete' }),
    reload: fn().mockName('router.reload'),
    on: () => () => {},
};

/* ---------- page + per-story state ---------- */

export type InertiaMock = {
    url?: string;
    component?: string;
    props?: Data;
    flash?: Data;
    form?: { errors?: Record<string, string>; processing?: boolean };
};

const MockContext = createContext<InertiaMock>({});

export function InertiaMockProvider({ value = {}, children }: {
    value?: InertiaMock;
    children: React.ReactNode;
}) {
    return <MockContext.Provider value={value}>{children}</MockContext.Provider>;
}

export function usePage() {
    const mock = useContext(MockContext);

    return {
        component: mock.component ?? 'Storybook',
        url: mock.url ?? '/',
        version: null,
        flash: mock.flash ?? {},
        props: { errors: {}, auth: { user: null }, ...mock.props } as Data,
    };
}

/* ---------- useForm ---------- */

// useForm(data) | useForm(key, data) | useForm(route, data) | useForm(method, url, data)
export function useForm(...args: any[]) {
    const mock = useContext(MockContext).form;
    const last = args[args.length - 1] ?? {};

    const bound: RouteDefinition | undefined =
        args.length === 3 ? { method: args[0], url: args[1] }
            : args.length === 2 && typeof args[0] === 'object' ? args[0]
                : undefined;

    const [defaults, setDefaultsState] = useState<Data>(last);
    const [data, setDataState] = useState<Data>(defaults);
    const [errors, setErrors] = useState<Record<string, string>>(mock?.errors ?? {});
    const transformer = useRef((d: Data) => d);

    const setData = (key: any, value?: any) =>
        setDataState((current) =>
            typeof key === 'function' ? key(current)
                : typeof key === 'string' ? { ...current, [key]: value }
                    : key,
        );

    const reset = (...fields: string[]) =>
        setDataState((current) =>
            fields.length
                ? { ...current, ...Object.fromEntries(fields.map((f) => [f, defaults[f]])) }
                : defaults,
        );

    const clearErrors = (...fields: string[]) =>
        setErrors((current) => (fields.length ? omit(current, fields) : {}) as Record<string, string>);

    const request = (target: Target, options?: Data) =>
        send(target, { ...options, data: transformer.current(data) });

    const to = (method: Method) => (url?: Target, options?: Data) => {
        const target = url ?? bound;
        request(resolve(target).url, { ...options, method });
    };

    return {
        data,
        setData,
        errors,
        hasErrors: Object.keys(errors).length > 0,
        setError: (key: any, value?: string) =>
            setErrors((current) => ({
                ...current,
                ...(typeof key === 'string' ? { [key]: value! } : key),
            })),
        clearErrors,
        reset,
        resetAndClearErrors: (...fields: string[]) => {
            reset(...fields);
            clearErrors(...fields);
        },
        setDefaults: (key?: any, value?: any) =>
            setDefaultsState((current) =>
                key === undefined ? data
                    : typeof key === 'string' ? { ...current, [key]: value }
                        : { ...current, ...key },
            ),
        isDirty: JSON.stringify(data) !== JSON.stringify(defaults),
        processing: mock?.processing ?? false,
        progress: null,
        wasSuccessful: false,
        recentlySuccessful: false,
        transform: (callback: (d: Data) => Data) => {
            transformer.current = callback;
        },
        // submit(method, url, opts) | submit(route, opts) | submit(opts)
        submit: (a?: any, b?: any, c?: any) => {
            if (typeof a === 'string') request(resolve(b).url, { ...c, method: a });
            else if (a?.url) request(a, b);
            else if (bound) request(bound, a);
        },
        get: to('get'),
        post: to('post'),
        put: to('put'),
        patch: to('patch'),
        delete: to('delete'),
        cancel: () => {},
    };
}

/* ---------- Link ---------- */

export const Link = React.forwardRef<any, any>(function Link(
    { href, method, as = 'a', data, onClick, children, ...props },
    ref,
) {
    const target = resolve(href, method);
    const Component: any = as === 'a' && target.method !== 'get' ? 'button' : as;

    return (
        <Component
            {...omit(props, VISIT_PROPS)}
            ref={ref}
            {...(Component === 'a' ? { href: target.url } : {})}
            {...(Component === 'button' ? { type: 'button' } : {})}
            onClick={(event: React.MouseEvent) => {
                onClick?.(event);
                if (event.defaultPrevented) return;
                event.preventDefault();
                send(target, { data });
            }}
        >
            {children}
        </Component>
    );
});

/* ---------- Form ---------- */

const FORM_PROPS = [
    ...VISIT_PROPS, 'options', 'resetOnSuccess', 'resetOnError', 'setDefaultsOnSuccess',
    'disableWhileProcessing', 'validateFiles', 'validationTimeout', 'withAllErrors',
];

export const Form = React.forwardRef<any, any>(function Form(
    { action, method, transform = (d: Data) => d, onSubmit, onChange, children, ...props },
    ref,
) {
    const form = useForm({});
    const element = useRef<HTMLFormElement>(null);
    const [isDirty, setDirty] = useState(false);
    const target = resolve(action, method);

    const submit = (submitter?: HTMLElement | null) => {
        const values = new FormData(element.current!, submitter);
        const data: Data = {};

        new Set(values.keys()).forEach((key) => {
            if (key.endsWith('[]')) data[key.slice(0, -2)] = values.getAll(key);
            else data[key] = values.get(key);
        });

        send(target, { data: transform(data) });
    };

    const slot = {
        errors: form.errors,
        hasErrors: form.hasErrors,
        setError: form.setError,
        clearErrors: form.clearErrors,
        processing: form.processing,
        progress: null,
        wasSuccessful: false,
        recentlySuccessful: false,
        isDirty,
        submit: () => submit(),
        reset: () => {
            element.current?.reset();
            setDirty(false);
        },
        resetAndClearErrors: () => {
            element.current?.reset();
            setDirty(false);
            form.clearErrors();
        },
        defaults: () => setDirty(false),
    };

    React.useImperativeHandle(ref, () => slot);

    return (
        <form
            {...omit(props, FORM_PROPS)}
            ref={element}
            action={target.url}
            method={target.method === 'get' ? 'get' : 'post'}
            onChange={(event) => {
                setDirty(true);
                onChange?.(event);
            }}
            onSubmit={(event) => {
                event.preventDefault();
                onSubmit?.(event);
                submit((event.nativeEvent as SubmitEvent).submitter);
            }}
        >
            {typeof children === 'function' ? children(slot) : children}
        </form>
    );
});

export const Head = (_props: { title?: string; children?: React.ReactNode }) => null;
