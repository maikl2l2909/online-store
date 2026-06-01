/**
 * Created by hilbr on 06.10.2017.
 */
/* push-уведомление */
$(document).ready(function () {

        function notifyMe() {
            var notification = new Notification("modnayamoda.by", {
                tag: "ache-mail",
                body: "Поступили новые заказы на товары",
                icon: "/img/anonymous.jpg"
            });
        }

        function notifSet() {
            if (!("Notification" in window))
                alert("Ваш браузер не поддерживает уведомления.");
            else if (Notification.permission === "granted")
                notifyMe();
            else if (Notification.permission !== "denied") {
                Notification.requestPermission(function (permission) {
                    if (!('permission' in Notification))
                        Notification.permission = permission;
                    if (permission === "granted")
                        notifyMe();
                });
            }
        }
       notifSet();
    });
