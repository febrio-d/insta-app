export interface User {
  id: number;
  name: string;
  email: string;
}

export interface Like {
  id?: number;
  user_id: number;
  post_id: number;
}

export interface Comment {
  id: number;
  user_id: number;
  post_id: number;
  content: string;
  user: User;
  created_at?: string;
  updated_at?: string;
}

export interface Post {
  id: number;
  user_id: number;
  content: string | null;
  image: string | null;
  user: User;
  likes: Like[];
  comments: Comment[];
  created_at?: string;
  updated_at?: string;
}
