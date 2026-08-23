<?php
route('GET','/',fn()=>auth_user()?redirect(auth_user()['role'].'/dashboard'):redirect('login'));
route('GET','/tickets',fn()=>(new TicketController)->index());
route('GET','/tickets/create',fn()=>(new TicketController)->create());
route('POST','/tickets/create',fn()=>(new TicketController)->create());
route('GET','/tickets/{id}',fn($id)=>(new TicketController)->show($id));
route('GET','/notifications',fn()=>(new NotificationController)->index());
