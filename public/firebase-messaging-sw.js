importScripts("https://www.gstatic.com/firebasejs/8.3.2/firebase-app.js");
importScripts("https://www.gstatic.com/firebasejs/8.3.2/firebase-messaging.js");
const firebaseConfig = {
  apiKey: "AIzaSyDtaGXVJu6rl3mFoI5SuCrY6G63YtAXWC8",
  authDomain: "fineme-8d3b3.firebaseapp.com",
  projectId: "fineme-8d3b3",
  storageBucket: "fineme-8d3b3.appspot.com",
  messagingSenderId: "498695626157",
  appId: "1:498695626157:web:d8bd657554bf1d27f61524",
  measurementId: "G-KEJFWNN7L1",
};
firebase.initializeApp(firebaseConfig);

const messaging = firebase.messaging();
messaging.setBackgroundMessageHandler(function ({
  data: { title, body, icon },
}) {
  return self.registration.showNotification(title, { body, icon });
});
