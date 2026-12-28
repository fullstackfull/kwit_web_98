importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-app.js');
importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-messaging.js');
importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-auth.js');

firebase.initializeApp({
    apiKey: "AIzaSyCDc9xYCYYbtUWfCzTD5Z_0-GgAtVMSi0I",
    authDomain: "kw-cosmetics.firebaseapp.com",
    projectId: "kw-cosmetics",
    storageBucket: "kw-cosmetics.firebasestorage.app",
    messagingSenderId: "677098361382",
    appId: "1:677098361382:android:3e29a2065c6150c0bb0ce7",
    measurementId: ""
});

const messaging = firebase.messaging();
messaging.setBackgroundMessageHandler(function(payload) {
    return self.registration.showNotification(payload.data.title, {
        body: payload.data.body || '',
        icon: payload.data.icon || ''
    });
});