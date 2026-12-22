export interface Profile {
    name: string;
    headline: string;
    intro: string;
    bio: string;
    availability: string;
    available: boolean;
}
export interface Shared {
    [key: string]: unknown;
    profile: Profile | null;
    site: { site_name: string; blog_enabled: boolean } | null;
    socials: { id: number; label: string; url: string }[];
    resumeAvailable: boolean;
    flash: { success?: string };
    adminResources: { key: string; label: string }[];
}
export interface Technology { id: number; name: string; group: string }
export interface Screenshot { id: number; alt: string; url: string }
export interface ProjectCard {
    id: number;
    title: string;
    slug: string;
    category: string;
    summary: string;
    technologies: Technology[];
    cover: Screenshot | null;
}
export interface Paginated<T> {
    data: T[];
    current_page: number;
    last_page: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}
export interface Service { id: number; title: string; description: string }
export interface Post { id: number; title: string; slug: string; excerpt: string }
