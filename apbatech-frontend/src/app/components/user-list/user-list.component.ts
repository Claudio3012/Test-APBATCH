import { Component, OnInit } from '@angular/core';
import { UserService } from '../../services/user.service';

@Component({
  selector: 'app-user-list',
  templateUrl: './user-list.component.html',
  styleUrls: ['./user-list.component.css']
})
export class UserListComponent implements OnInit {

  users: any[] = [];

  constructor(private userService: UserService) { }

  ngOnInit(): void {
    this.loadUsers();
  }

  loadUsers(): void {
    this.userService.getUsers()
      .subscribe({
        next: (res) => {
          this.users = res.data;
        },
        error: (err) => {
          console.error(err);
        }
      });
  }

  deleteUser(kduser: string): void {

    if (confirm('Yakin ingin menghapus user ini?')) {

      this.userService.deleteUser(kduser)
        .subscribe({
          next: () => {
            alert('User berhasil dihapus');
            this.loadUsers();
          },
          error: (err) => {
            console.error(err);
          }
        });

    }

  }

}