export interface LegalSection {
    title: string;
    body: string[];
    items: string[];
}

export interface LegalDocumentContent {
    updatedAt: string;
    intro: string;
    sections: LegalSection[];
}
