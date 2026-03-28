/**
 * MEDICAL JOURNAL: DYNAMIC DASHBOARD ENGINE
 * Real-time clinical status monitoring and faceted filtering for the editorial office.
 */

import { api } from './api.ts';
import { Manuscript, SubmissionStatus } from './types.ts';

class DashboardController {
  private updateInterval: number = 30000; // 30s Polling for changes
  private currentFilter: SubmissionStatus | null = null;

  constructor() {
    this.init();
  }

  private init() {
    this.startStatusPolling();
    this.setupFilterListeners();
  }

  private startStatusPolling() {
    setInterval(async () => {
      await this.refreshQueue();
    }, this.updateInterval);
  }

  private async refreshQueue() {
    // Note: Endpoint /api/dashboard_status.php must be implemented in the backend
    const response = await api.request<Manuscript[]>('/api/dashboard_status.php');
    if (response.success && response.data) {
      this.updateQueueUI(response.data);
    }
  }

  private updateQueueUI(manuscripts: Manuscript[]) {
    const queueBody = document.querySelector('.analysis-table tbody') as HTMLTableSectionElement;
    if (!queueBody) return;

    manuscripts.forEach(ms => {
      const row = document.querySelector(`tr[data-id="${ms.id}"]`) as HTMLTableRowElement;
      if (row) {
        const statusPill = row.querySelector('.status-pill') as HTMLSpanElement;
        if (statusPill && statusPill.innerText.trim() !== ms.status.replace('_', ' ')) {
          statusPill.innerText = ms.status.replace('_', ' ');
          statusPill.style.backgroundColor = this.getStatusColor(ms.status);
          statusPill.style.transition = 'background-color 0.5s ease';
        }
      }
    });
  }

  private getStatusColor(status: string): string {
    switch(status) {
      case 'Accepted':
      case 'Published': return 'var(--status-success)';
      case 'Rejected': return 'var(--status-error)';
      case 'Under_Review': return 'var(--status-audit)';
      default: return '#f1f5f9';
    }
  }

  private setupFilterListeners() {
    const filterSelect = document.querySelector('select[name="status"]') as HTMLSelectElement;
    if (filterSelect) {
      filterSelect.addEventListener('change', (e) => this.handleFilterChange(e));
    }
  }

  private handleFilterChange(e: Event) {
    const value = (e.target as HTMLSelectElement).value as SubmissionStatus;
    this.currentFilter = value || null;
    this.refreshQueue();
  }
}

// Global initialization gate
(window as any).dashboard = new DashboardController();
