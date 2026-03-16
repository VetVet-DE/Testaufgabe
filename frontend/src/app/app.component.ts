import { CommonModule } from '@angular/common';
import { HttpClient } from '@angular/common/http';
import { Component, OnInit, inject } from '@angular/core';
import { Observable, forkJoin } from 'rxjs';

interface HealthResponse {
  status: string;
  timestamp: string;
}

interface CattleGroup {
  id: number;
  name: string;
  cattleCount: number;
  cattle: Cow[];
}

interface Cow {
  ohrnummer: string;
  gebDatum: string;
  geschlecht: string;
  einstalldatum: string;
  ausstalldatum: string | null;
}

interface Farmer {
  id: number;
  name: string;
  groups: CattleGroup[];
}

interface FarmersResponse {
  farmers: Farmer[];
  defaultFromFarmer: string | null;
}

@Component({
  selector: 'app-root',
  standalone: true,
  imports: [CommonModule],
  templateUrl: './app.component.html',
  styleUrl: './app.component.scss'
})
export class AppComponent implements OnInit {
  private readonly http = inject(HttpClient);

  protected health?: HealthResponse;
  protected farmers: Farmer[] = [];
  protected selectedFarmerName = '';
  protected loading = true;
  protected error = '';

  public ngOnInit(): void {
    this.loadData().subscribe({
      next: ([health, farmersResponse]) => {
        this.health = health;
        this.farmers = farmersResponse.farmers;
        this.selectedFarmerName =
          farmersResponse.defaultFromFarmer ?? this.farmers[0]?.name ?? '';
        this.loading = false;
      },
      error: () => {
        this.error = 'Backend nicht erreichbar.';
        this.loading = false;
      }
    });
  }

  protected onFarmerChange(event: Event): void {
    const target = event.target as HTMLSelectElement;
    this.selectedFarmerName = target.value;
  }

  protected get selectedFarmer(): Farmer | undefined {
    return this.farmers.find((farmer) => farmer.name === this.selectedFarmerName);
  }

  private loadData(): Observable<[HealthResponse, FarmersResponse]> {
    return forkJoin([
      this.http.get<HealthResponse>('/api/health'),
      this.http.get<FarmersResponse>('/api/farmers')
    ]);
  }
}

