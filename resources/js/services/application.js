import api from './api.js';

/** The signed-in customer's account application (docs/api/applications.md). */
export default {
    current() {
        return api.get('/api/v1/applications/current');
    },
    startUrl: '/api/v1/applications',
    stepUrl: (id, step) => `/api/v1/applications/${id}/steps/${step}`,
    submitUrl: (id) => `/api/v1/applications/${id}/submit`,
    uploadDocument(id, documentType, file, onUploadProgress) {
        const body = new FormData();
        body.append('document_type', documentType);
        body.append('file', file);

        return api.post(`/api/v1/applications/${id}/documents`, body, { onUploadProgress });
    },
    deleteDocument(id, documentId) {
        return api.delete(`/api/v1/applications/${id}/documents/${documentId}`);
    },
    documentUrl: (id, documentId) => `/api/v1/applications/${id}/documents/${documentId}`,
    signedCopyUrl: (id) => `/api/v1/applications/${id}/signed-copy`,
    agreement(id) {
        return api.get(`/api/v1/applications/${id}/agreement`);
    },
};
