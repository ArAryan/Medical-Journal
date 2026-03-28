/**
 * MEDICAL JOURNAL: DYNAMIC AJAX BRIDGE (FETCH ENGINE)
 * Standardized communication layer for the PHP-to-TypeScript gateway.
 */

import { ApiResponse } from './types.ts';

class AjaxBridge {
  private static instance: AjaxBridge | null = null;
  private csrfToken: string | null = null;

  private constructor() {
    this.csrfToken = (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content || null;
  }

  public static getInstance(): AjaxBridge {
    if (!this.instance) {
      this.instance = new AjaxBridge();
    }
    return this.instance;
  }

  /**
   * Generalized Request Wrapper
   */
  public async request<T>(endpoint: string, method: string = 'GET', data: any = null): Promise<ApiResponse<T>> {
    const options: RequestInit = {
      method,
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-Token': this.csrfToken || '',
        'Accept': 'application/json'
      }
    };

    if (data && method !== 'GET') {
      options.body = data instanceof FormData ? data : JSON.stringify(data);
      if (!(data instanceof FormData)) {
        (options.headers as any)['Content-Type'] = 'application/json';
      }
    }

    try {
      const response = await fetch(endpoint, options);
      const result: ApiResponse<T> = await response.json();
      
      // Update CSRF Token if provided in response
      if (result.csrfToken) {
        this.csrfToken = result.csrfToken;
      }

      return result;
    } catch (error) {
      console.error('Clinical Bridge Error:', error);
      return { success: false, error: 'Network communication failure.' };
    }
  }
}

export const api = AjaxBridge.getInstance();
