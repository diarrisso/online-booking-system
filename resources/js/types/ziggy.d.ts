import { RouteParams, Router } from 'ziggy-js';

declare global {
    function route(join: string, conferenceId: number): Router;
    function route(name: string, params?: RouteParams<typeof name> | undefined, absolute?: boolean): string;
}

declare module '@vue/runtime-core' {
    interface ComponentCustomProperties {
        route: typeof route;
    }
}
