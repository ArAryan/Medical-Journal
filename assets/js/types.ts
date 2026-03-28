/**
 * MEDICAL JOURNAL: UNIFIED CLINICAL TYPE DEFINITIONS
 * Scholarly data contracts for the frontend-to-backend bridge.
 */

export enum SubmissionStatus {
  Draft = 'Draft',
  Submitted = 'Submitted',
  Technical_Check = 'Technical_Check',
  Under_Review = 'Under_Review',
  Decision_Pending = 'Decision_Pending',
  Accepted = 'Accepted',
  Rejected = 'Rejected',
  Published = 'Published'
}

export interface User {
  id: number;
  name: string;
  email: string;
  role: 'Author' | 'Reviewer' | 'Editor' | 'Admin';
  specialtyId?: number;
  isVerified: boolean;
}

export interface Manuscript {
  id: number;
  authorId: number;
  editorId?: number;
  title: string;
  abstract: string;
  content?: string;
  status: SubmissionStatus;
  doi?: string;
  createdAt: string;
  updatedAt: string;
}

export interface Review {
  id: number;
  manuscriptId: number;
  reviewerId: number;
  originalityScore?: number;
  methodologyScore?: number;
  clarityScore?: number;
  isCompleted: boolean;
  dueDate: string;
}

export interface ApiResponse<T> {
  success: boolean;
  data?: T;
  error?: string;
  csrfToken?: string;
}
