/**
 * MEDICAL JOURNAL: SUBMISSION STATE MACHINE
 * Robust TypeScript controller for the multi-step scholarly wizard.
 */

import { api } from './api.ts';
import { Manuscript, SubmissionStatus } from './types.ts';

class SubmissionWizard {
  private currentStep: number = 1;
  private totalSteps: number = 4;
  private manuscript: Partial<Manuscript> = {};

  constructor() {
    this.init();
  }

  private init() {
    this.renderStep(this.currentStep);
    this.setupEventListeners();
  }

  private setupEventListeners() {
    // Character Counter for Abstract
    const abstractArea = document.querySelector('textarea[name="abstract"]') as HTMLTextAreaElement;
    if (abstractArea) {
      abstractArea.addEventListener('input', (e) => this.handleAbstractInput(e));
    }
  }

  /**
   * Navigate to Next Step with Validation
   */
  public async nextStep(step: number) {
    if (!this.validateStep(this.currentStep)) {
      alert("Please ensure all clinical fields for this step are complete.");
      return;
    }

    this.currentStep = step;
    this.renderStep(this.currentStep);
    await this.syncDraft();
  }

  private validateStep(step: number): boolean {
    // Clinical validation logic
    if (step === 1) {
      const title = (document.querySelector('input[name="title"]') as HTMLInputElement)?.value;
      const abstract = (document.querySelector('textarea[name="abstract"]') as HTMLTextAreaElement)?.value;
      return !!(title && abstract);
    }
    return true; 
  }

  private renderStep(step: number) {
    document.querySelectorAll('.wizard-step').forEach(el => (el as HTMLElement).style.display = 'none');
    const target = document.getElementById('step-' + step);
    if (target) target.style.display = 'block';

    // Update Progress UI
    document.querySelectorAll('.step-node').forEach(el => {
      (el as HTMLElement).style.background = 'white';
      (el as HTMLElement).style.color = '#64748b';
    });
    
    const activeNode = document.getElementById('step-node-' + step);
    if (activeNode) {
      activeNode.style.background = '#f1f5f9';
      activeNode.style.color = '#4f46e5';
    }
  }

  /**
   * Real-time Abstract Validation
   */
  private handleAbstractInput(e: Event) {
    const target = e.target as HTMLTextAreaElement;
    const wordCount = target.value.trim().split(/\s+/).length;
    // UI Feedback logic could be added here
    if (wordCount > 300) {
      target.style.borderColor = '#ef4444';
    } else {
      target.style.borderColor = '#e2e8f0';
    }
  }

  /**
   * Sync Manuscript Draft with API
   */
  private async syncDraft() {
    // logic for partial sync to api/draft_handler.php
  }
}

// Global instance gateway
(window as any).wizard = new SubmissionWizard();
