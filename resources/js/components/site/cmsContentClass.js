/**
 * Typography for rich-text HTML from the CMS (rendered with v-html), using the
 * theme tokens. Shared by CMS pages and FAQ answers.
 */
export const cmsContentClass = [
    'text-base leading-relaxed text-body',
    '[&_p]:mt-4 [&_p:first-child]:mt-0',
    '[&_h2]:mt-10 [&_h2]:text-2xl [&_h2]:font-light [&_h2]:tracking-tight [&_h2]:text-heading',
    '[&_h3]:mt-8 [&_h3]:text-lg [&_h3]:font-medium [&_h3]:text-heading',
    '[&_h4]:mt-6 [&_h4]:font-medium [&_h4]:text-heading',
    '[&_ul]:mt-4 [&_ul]:list-disc [&_ul]:space-y-1.5 [&_ul]:pl-6',
    '[&_ol]:mt-4 [&_ol]:list-decimal [&_ol]:space-y-1.5 [&_ol]:pl-6',
    '[&_li]:marker:text-faint',
    '[&_a]:text-accent [&_a]:underline [&_a]:underline-offset-2 [&_a:hover]:text-accent-hover',
    '[&_strong]:font-semibold [&_strong]:text-heading',
    '[&_blockquote]:mt-6 [&_blockquote]:border-l-2 [&_blockquote]:border-accent [&_blockquote]:bg-section [&_blockquote]:px-5 [&_blockquote]:py-4',
    '[&_img]:mt-6 [&_img]:h-auto [&_img]:max-w-full',
    '[&_table]:mt-6 [&_table]:w-full [&_table]:text-sm [&_td]:border [&_td]:border-line [&_td]:px-3 [&_td]:py-2',
    '[&_th]:border [&_th]:border-line [&_th]:bg-section [&_th]:px-3 [&_th]:py-2 [&_th]:text-left [&_th]:font-medium',
].join(' ');
