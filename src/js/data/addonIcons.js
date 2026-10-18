import {
    MapPin, ShieldCheck, Type, Globe, Phone, CalendarOff, CalendarClock, Star,
    Banknote, ShieldAlert, Palette, SeparatorHorizontal, Database, ListChecks,
    CalendarCheck, GitBranch, Columns3, MessageSquare, FileText, Paintbrush,
    FormInput, FilePlus, AppWindow, UserPlus, Link, Hash, ShoppingCart, Save,
    Eye, Mail, ShieldBan, Link2, EyeOff, Webhook, Send, ToggleLeft,
    KeyRound, SlidersHorizontal, Upload, Image, PenTool, Zap,
} from "lucide-react";

// Maps each addon key (see data/addons.js) to a representative lucide-react
// icon. Shared by the Addons grid and the Home "Popular Addons" highlights.
const ICONS = {
    // Fields
    'address': MapPin,
    'simple-captcha': ShieldCheck,
    'dynamic-text': Type,
    'country-list': Globe,
    'phone': Phone,
    'restrict-date': CalendarOff,
    'date-time': CalendarClock,
    'star-rating': Star,
    'yes-no': ToggleLeft,
    'iban': Banknote,
    'website-url': Link2,
    'honeypot': ShieldAlert,
    'hidden-field': EyeOff,
    'color-picker': Palette,
    'section-divider': SeparatorHorizontal,
    // Features
    'entries': Database,
    'multistep': ListChecks,
    'booking': CalendarCheck,
    'conditional': GitBranch,
    'column': Columns3,
    'conversational': MessageSquare,
    'pdf-generator': FileText,
    'form-styler': Paintbrush,
    'pre-populate': FormInput,
    'post-submission': FilePlus,
    'popup-form': AppWindow,
    'user-registration': UserPlus,
    'redirection': Link,
    'submission-id': Hash,
    'wc-checkout': ShoppingCart,
    'save': Save,
    'preview-submission': Eye,
    'email-summaries': Mail,
    'spam-blocker': ShieldBan,
    'webhooks': Webhook,
    'telegram': Send,
    // Pro addons
    'password': KeyRound,
    'range-slider': SlidersHorizontal,
    'file-upload': Upload,
    'image-upload': Image,
    'signature': PenTool,
    'zapier': Zap,
    'mailchimp': Mail,
    'captcha': ShieldCheck,
};

// Icon used when a key has no explicit mapping above.
export const DefaultIcon = Star;

export const getAddonIcon = key => ICONS[key] || DefaultIcon;

export default ICONS;
