import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { User } from '../model/user.model';

@Injectable({
  providedIn: 'root'
})
export class UserService {

  private apiUrl = 'http://127.0.0.1:8000/api';

  constructor(private http: HttpClient) { }

  // GET ALL
  getUsers(): Observable<any> {
    return this.http.get(`${this.apiUrl}/userlogin`);
  }

  // GET BY ID
  getUser(kduser: string): Observable<any> {
    return this.http.get(`${this.apiUrl}/userlogin/${kduser}`);
  }

  // INSERT
  createUser(user: User): Observable<any> {
    return this.http.post(`${this.apiUrl}/userlogin`, user);
  }

  // UPDATE
  updateUser(kduser: string, user: User): Observable<any> {
    return this.http.put(`${this.apiUrl}/userlogin/${kduser}`, user);
  }

  // DELETE
  deleteUser(kduser: string): Observable<any> {
    return this.http.delete(`${this.apiUrl}/userlogin/${kduser}`);
  }
}