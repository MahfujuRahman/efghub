/**
 * The account-opening form on the website side: pre-check questions, step names and
 * answer options. PLACEHOLDERS until the client's compliance advisers confirm them
 * (decisions D9 and D16). The server checks the same rules in app/Support/ApplicationForm.php.
 */

export const accountTypes = {
    individual: { title: 'Individual account', short: 'Individual', segment: 'individual' },
    corporate: { title: 'Corporate account', short: 'Corporate', segment: 'corporate' },
};

/**
 * One question per screen. `stopWhen` + `stop` show an info box instead of Next.
 * Kinds: 'country' (searchable list), 'choice' (radio list), 'yesno'.
 */
export const precheckQuestions = {
    individual: [
        {
            key: 'country_of_residence',
            kind: 'country',
            question: 'In which country do you live?',
            help: 'Your country of residence for tax purposes.',
        },
        {
            key: 'nationality',
            kind: 'country',
            question: 'What is your nationality?',
            help: 'If you have more than one, choose the one on the ID you will upload.',
        },
        {
            key: 'is_adult',
            kind: 'yesno',
            question: 'Are you 18 years or older?',
            stopWhen: false,
            stop: {
                title: 'You need to be 18 or older',
                text: 'Only adults can open an individual account online. Please contact us if you would like to talk about an account for a young person.',
            },
        },
    ],
    corporate: [
        {
            key: 'country_of_incorporation',
            kind: 'country',
            question: "Let's get started! In which country is the company incorporated?",
            help: 'If it is not incorporated yet, choose the country where it will be.',
        },
        {
            key: 'legal_form',
            kind: 'choice',
            question: 'What legal form does the company have?',
            options: [
                { value: 'sole_proprietorship', label: 'Sole proprietorship' },
                { value: 'limited_company', label: 'Private limited company' },
                { value: 'public_company', label: 'Public limited company' },
                { value: 'partnership', label: 'Partnership' },
                { value: 'foundation', label: 'Foundation or association' },
                { value: 'other', label: 'Other legal form' },
            ],
        },
        {
            key: 'held_by_company',
            kind: 'choice',
            question: 'Is the company owned by another company?',
            options: [
                { value: 'no', label: 'No, it is owned by people' },
                { value: 'yes', label: 'Yes, another company owns all or part of it' },
            ],
        },
        {
            key: 'is_registered',
            kind: 'yesno',
            question: 'Is the company entered in the commercial register?',
            yesLabel: 'Yes, the entry is confirmed',
            noLabel: 'No, not yet',
            stopWhen: false,
            stop: {
                title: 'Waiting for the register entry?',
                text: 'Come back once the company is entered in the commercial register. You will need the register extract for your application.',
            },
        },
    ],
};

export const stepTitles = {
    personal: 'Personal details',
    company: 'Company details',
    address: 'Address',
    people: 'Representatives and owners',
    documents: 'Documents and selfie',
    declarations: 'Declarations',
    review: 'Review',
    signature: 'Sign and submit',
};

export const summarySteps = {
    individual: [
        { title: 'Your details', text: 'Personal details and address.' },
        { title: 'Documents and selfie', text: 'Your ID, a selfie and a proof of address. Our team checks them by hand.' },
        { title: 'Sign the agreement', text: 'Read the account agreement and sign it on screen.' },
        { title: 'Review by our team', text: 'Usually within 2–3 business days. We will email you.' },
    ],
    corporate: [
        { title: 'Your company', text: 'Company details, address, representatives and owners.' },
        { title: 'Documents and selfie', text: 'Company documents and your ID and selfie as representative.' },
        { title: 'Sign the agreement', text: 'Read the account agreement and sign it on screen.' },
        { title: 'Review by our team', text: 'Usually within 2–3 business days. We will email you.' },
    ],
};

export const legalForms = precheckQuestions.corporate[1].options;

export const idTypes = [
    { value: 'passport', label: 'Passport' },
    { value: 'national_id', label: 'National ID card' },
    { value: 'driving_licence', label: 'Driving licence' },
];

export const sourcesOfFunds = [
    { value: 'salary', label: 'Salary or pension' },
    { value: 'business_income', label: 'Business income' },
    { value: 'savings', label: 'Savings' },
    { value: 'inheritance', label: 'Inheritance or gift' },
    { value: 'investments', label: 'Investments' },
    { value: 'sale_of_property', label: 'Sale of property' },
    { value: 'other', label: 'Other' },
];

export const monthlyDeposits = [
    { value: 'under_10k', label: 'Under 10,000' },
    { value: '10k_50k', label: '10,000 – 50,000' },
    { value: '50k_250k', label: '50,000 – 250,000' },
    { value: 'over_250k', label: 'Over 250,000' },
];

/** Help text shown under each KYC upload. */
export const documentHints = {
    id_front: 'The page or side with your photo. All four corners visible, no glare.',
    id_back: 'The other side of your ID card or driving licence.',
    selfie: 'A clear photo of your face, looking at the camera, without sunglasses or hat.',
    proof_of_address: 'A utility bill or bank statement from the last 3 months showing your name and address.',
    company_registration: 'Certificate of incorporation or a commercial register extract, not older than 3 months.',
    company_articles: 'The current articles of association (or partnership agreement).',
    company_proof_of_address: 'A document showing the company’s registered address, from the last 3 months.',
};

export const optionLabel = (options, value) => options.find((option) => option.value === value)?.label ?? value ?? '';
