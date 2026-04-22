import { defineStore } from 'pinia'
export const useSettingStore = defineStore("setting", {
    state: () => ({
      settingData: [],
      
    }),
    getters: {
      setting: state => state.settingData,
      
      },
    actions: {
       async getSetting() {
       const response = await axios.get(`api/setting`);
          this.settingData= await response.data;
      },
       async getBackendSetting() {
       const response = await axios.get(`setting-data`);
          this.settingData= await response.data;
      },
     
    }
  });
  