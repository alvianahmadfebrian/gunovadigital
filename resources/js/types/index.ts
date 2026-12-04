export type CategoryItem = {
    slug: string;
    name: string;
    summary: string;
    url?: string;
};

export type ProductPreviewSlide = {
    key: string;
    title: string;
    caption: string;
    image_path: string | null;
};

export type ProductFeature = {
    title: string;
    detail: string;
};

export type ProductItem = {
    slug: string;
    name: string;
    tagline: string;
    category_slug: string;
    category_name: string;
    price: number;
    extended_price: number | null;
    formatted_price: string;
    version: string;
    updated_at: string;
    has_demo: boolean;
    preview_type: string;
    preview_images: ProductPreviewSlide[];
    short_description: string;
    full_description: string[];
    benefits: string[];
    features: ProductFeature[];
    target_users: string[];
    detail_url: string;
    demo_url: string | null;
};

export type BrandSocial = {
    name: string;
    handle: string;
    url: string;
};

export type BrandConfig = {
    brand: {
        name: string;
        short_name: string;
        tagline: string;
        description: string;
        logo: string;
        mark: string;
        year: string;
    };
    contact: {
        email: string;
        support_email: string;
        whatsapp_number: string;
        whatsapp_display: string;
        location: string;
        hours: string;
        response_sla: string;
    };
    social: BrandSocial[];
    splash?: {
        enabled: boolean;
        once_per_session: boolean;
        session_key: string;
    };
};

export type SharedPageProps = {
    brandName: string;
    brand: BrandConfig;
    categories: CategoryItem[];
    cartCount: number;
    csrfToken: string;
    flash: {
        status?: string | null;
    };
    routes: {
        home: string;
        productsIndex: string;
        about: string;
        contactIndex: string;
        cartIndex: string;
        cartAdd: string;
        legalPrivacy: string;
        legalTerms: string;
        legalLicense: string;
    };
};
