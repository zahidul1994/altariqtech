import { defineStore } from 'pinia'

export const useCommentStore = defineStore("comment", {
    state: () => ({
      commentsData: [],
      commentData: [],
      allCommentsData: [],
      blogCommentsData: [],
      authorCommentsData: [],
     
    }),
    getters: {
      comments: state => state.commentsData,
      allComments: state => state.allCommentsData,
      blogComments: state => state.blogCommentsData,
      authorComments: state => state.authorCommentsData,
      
      },
    actions: {
       async getComments(page,limit,keyword) {
        const response = await axios.get(`?page=${page}&limit=${limit}&q=${keyword}`);
          this.commentsData= await response.data;
      },
      async editComment(id) {
        const response = await axios.get(`comment/${id}/edit`);
          this.commentData= await response.data;
      },

      async deleteComment(id) {
        await axios.delete(`comment/${id}`);
      },

    
      async getCommentByBlogId(Id) {
        const response = await axios.get(`api/blog-comment/${Id}`);
          this.blogCommentsData= await response.data;
      },
        async getAuthorComments(username) {
          const response = await axios.get(`api/author/${username}/comments`);
            this.authorCommentsData= await response.data;
        }

    }
  });
  