// Profile, skills and experience are kept directly in Vue (no database).

export const profile = {
    name: 'Megan Estores',
    tagline: 'Learning, Creating, and Growing Through Technology',
    intro: "Hi! I'm Megan Estores, a BS Information Systems student who enjoys learning about technology, creativity, and different ways to solve problems.",
    photo: '/images/profile.jpg',
    about: 'I am a BS Information Systems student who is interested in technology, creativity, and continuous learning. I enjoy exploring new ideas and finding practical ways to use technology to solve problems.',
    hobbies:
        'Outside academics, I enjoy singing, dancing, drawing, painting, photography, reading, and listening to music.',
    goals: 'My goal is to continue developing my skills, become more disciplined and independent, and build a future that gives me freedom, stability, and opportunities to grow.',
};

export type Skill = { title: string; description: string };

export const skills: Skill[] = [
    {
        title: 'Communication',
        description:
            'Expressing ideas clearly and working effectively with others.',
    },
    {
        title: 'Research',
        description:
            'Gathering information, analyzing sources, and finding useful solutions.',
    },
    {
        title: 'Creative Thinking',
        description:
            'Exploring new ideas and finding creative ways to solve problems.',
    },
    {
        title: 'Problem-Solving',
        description:
            'Breaking down challenges and developing practical solutions.',
    },
];

export type ExperienceItem = {
    year: string;
    role: string;
    place: string;
};

export const experience: ExperienceItem[] = [
    {
        year: 'Present',
        role: 'BS Information Systems Student',
        place: 'Caraga State University',
    },
    {
        year: '2026',
        role: 'Web Development Project',
        place: 'Personal Portfolio',
    },
    {
        year: '2026',
        role: 'Capstone System Development',
        place: 'WashEase',
    },
];
