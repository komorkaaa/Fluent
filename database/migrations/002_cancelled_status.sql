-- Добавляет статус «Отменена» (отмена заявки пользователем из личного кабинета).

INSERT INTO application_statuses (name, sort_order)
VALUES ('Отменена', 6)
ON CONFLICT (name) DO NOTHING;
