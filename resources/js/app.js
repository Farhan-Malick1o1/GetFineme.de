
require('./bootstrap');

import { createApp } from 'vue';

import Notifications from './components/Notifications.vue';
import AdminNotifications from './components/AdminNotifications.vue';
import LiveChat from './components/LiveChat.vue';
import NotificationItem from './components/NotificationItem.vue';
import intlTelInput from 'intl-tel-input';
import 'intl-tel-input/build/css/intlTelInput.css';


document.addEventListener("DOMContentLoaded", function () {
  const input = document.querySelector("#mobile");
  intlTelInput(input, {
      initialCountry: "de", // Set Germany as the default country
      geoIpLookup: function(callback) {
          fetch('https://ipinfo.io/json?token=YOUR_API_TOKEN') // replace YOUR_API_TOKEN with a valid token if needed
              .then(response => response.json())
              .then(data => callback(data.country))
              .catch(() => callback('us'));
      },
      utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
  });
});

const app = createApp({});

app.component('notifications',Notifications);


app.mount("#vue_notification");

//if this div exist run it
var vue_notification_page =  document.getElementById('vue_notification_page');

if (typeof(vue_notification_page) != 'undefined' && vue_notification_page != null)
{
  // Exists.
  const app2 = createApp({});
  
  app2.component('notification_item',NotificationItem);
  app2.mount("#vue_notification_page");
}

//if this div exist run it
var kk_live_chat =  document.getElementById('kk_live_chat');

if (typeof(kk_live_chat) != 'undefined' && kk_live_chat != null)
{
  // Exists.
    const app3 = createApp({});
    
    app3.component('live-chat',LiveChat);
    app3.mount("#kk_live_chat");
}
//########admin
//if this div exist run it
var vue_admin_notification =  document.getElementById('vue_admin_notification');

if (typeof(vue_admin_notification) != 'undefined' && vue_admin_notification != null)
{
  // Exists.
    const app5 = createApp({});
    
    app5.component('admin-notifications',AdminNotifications);
    app5.mount("#vue_admin_notification");
}



