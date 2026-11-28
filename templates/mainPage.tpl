<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Yaselda-Admin</title>
    <link rel="stylesheet" href="../admin.css">
</head>
<body class="style-mainPage">
<div class="admin-menu">
    <div class="style-align">
        <img src="../sanat-images/logo.svg" style="width: 230px; height: 70px;">
        <p class="color-dark font-size14 font-unbounded-regular">Администратор</p>
    </div>
    <div class="adminMenu-sections">
        <a href="mainPage.php" class="color-dark font-unbounded-regular font-size18 admin-btn">МЕНЮ</a>
        <a href="mainPage.php?page=home" class="color-dark font-unbounded-regular font-size18 admin-btn">ГЛАВНАЯ</a>
        <a href="mainPage.php?page=about" class="color-dark font-unbounded-regular font-size18 admin-btn">О САНАТОРИИ</a>
        <a href="mainPage.php?page=doctors" class="color-dark font-unbounded-regular font-size18 admin-btn">ВРАЧИ</a>
        <a href="rooms.php" class="color-dark font-unbounded-regular font-size18 admin-btn" style="display: none">ПРОЖИВАНИЕ</a>
        <a href="procedures.php" class="color-dark font-unbounded-regular font-size18 admin-btn" style="display: none">ПРОЦЕДУРЫ</a>
        <a href="spaProcedures.php" class="color-dark font-unbounded-regular font-size18 admin-btn" style="display: none">СПА-ПРОЦЕДУРЫ</a>
        <a href="mainPage.php?page=contacts" class="color-dark font-unbounded-regular font-size18 admin-btn">КОНТАКТЫ</a>
    </div>
    <a class="exit-btn color-beige font-unbounded-regular font-size16" href="/includes/exit.php">Выход</a>

</div>
<div class="work-space">
    <div class="inside-workSpace" id="menu-show" style="display: {MENU_DISPLAY}">
        <div>
            <p class="color-green font-unbounded-regular font-size36">МЕНЮ</p>
            <p class="color-dark font-size14 font-unbounded-regular">Просмотр</p>
        </div>
        <div class="table-container">
            <table class="admin-table font-unbounded-regular font-size16 color-dark">
                <thead>
                <tr class="font-unbounded-regular">
                    <th>ID</th>
                    <th>Название</th>
                    <th>Ссылка</th>
                    <th>Порядковый номер</th>
                    <th>Видимость</th>
                    <th>Действия</th>
                </tr>
                </thead>
                <tbody>
                    {MENU_TABLE}
                </tbody>
            </table>
        </div>
        <div class="button-place">
            <a href="/templates/mainPage.php?add=menu" class="font-size18 font-unbounded-regular editSave-btn" style="text-decoration: none;">Добавить запись</a>
        </div>
    </div>
    <div class="inside-workSpace" id="menu-editing" style="display: {MENU_EDIT_DISPLAY};">
        <div>
            <p class="color-green font-unbounded-regular font-size36">МЕНЮ</p>
            <p class="color-dark font-size14 font-unbounded-regular">{TASK_NAME}</p>
        </div>
        <form action="/includes/edit-menuItem.php" method="POST">
            <input type="hidden" name="menu_id" value="{MENU_ID}">
            <div class="input-space">
                <div style="display: flex; flex-direction: row; gap: 50px; align-items: center;">
                    <label class="color-dark font-size-16 font-unbounded-regular" style="width: 195px;">Название</label>
                    <input type="text" name="name" value="{MENU_NAME}" class="input-field font-size-16 font-unbounded-regular" autocomplete="username">
                </div>
            </div>
            <div class="input-space">
                <div style="display: flex; flex-direction: row; gap: 50px; align-items: center;">
                    <label class="color-dark font-size-16 font-unbounded-regular" style="width: 195px;">Ссылка</label>
                    <input type="text" name="link" value="{MENU_LINK}" class="input-field font-size-16 font-unbounded-regular" autocomplete="username">
                </div>
            </div>
            <div class="input-space">
                <div style="display: flex; flex-direction: row; gap: 50px; align-items: center;">
                    <label class="color-dark font-size-16 font-unbounded-regular" style="width: 195px;">Порядковый номер</label>
                    <input type="text" name="position" value="{MENU_POSITION}" class="input-field font-size-16 font-unbounded-regular" autocomplete="username">
                </div>
            </div>
            <div class="input-space">
                <div style="display: flex; flex-direction: row; gap: 50px; align-items: center;">
                    <label class="color-dark font-size-16 font-unbounded-regular" style="width: 195px;">Видимость</label>
                    <select name="visible" class="input-field font-size-16 font-unbounded-regular" style="cursor: pointer; width: 227px;">
                        <option value="1" {SELECTED_VISIBLE}>Виден</option>
                        <option value="0"  {SELECTED_HIDDEN}>Скрыт</option>
                    </select>
                </div>
            </div>
            <div class="button-place">
                <button type="submit" class="font-size18 font-unbounded-regular editSave-btn">Сохранить</button>
                <a href="/templates/mainPage.php" class="font-size18 font-unbounded-regular editCancel-btn" style="margin-left: 40px; text-decoration: none;">Отмена</a>
            </div>
        </form>

    </div>
    <div class="inside-workSpace" id="edit-pageText" style="display: {PAGE_DISPLAY}">
        <div>
            <p class="color-green font-unbounded-regular font-size36">{PAGE_NAME}</p>
            <p class="color-dark font-size14 font-unbounded-regular">Редактирование</p>
        </div>
        <form method="POST" action="/includes/save-pageText.php" class="blockTextarea-style">
            <input type="hidden" name="page_link" value="{PAGE_LINK}">
            <textarea name="page_text" class="color-dark font-size16 font-unbounded-regular style-textarea">{PAGE_TEXT}</textarea>
            <div class="button-place">
                <button type="submit" class="font-size18 font-unbounded-regular editSave-btn">Сохранить</button>
            </div>
        </form>
    </div>
    <div class="inside-workSpace" id="doctors-show" style="display: {DOCTORS_DISPLAY};">
        <div>
            <p class="color-green font-unbounded-regular font-size36">ВРАЧИ</p>
            <p class="color-dark font-size14 font-unbounded-regular">Просмотр</p>
        </div>
        <div class="doctors-cards-container">
            {DOCTORS_CARDS}
        </div>
        <div class="button-place">
            <a href="/templates/mainPage.php?add_doctor=doctor" class="font-size18 font-unbounded-regular editSave-btn" style="text-decoration: none;">Добавить врача</a>
        </div>
    </div>
    <div class="inside-workSpace" id="doctors-editing" style="display: {DOCTOR_EDIT_DISPLAY};">
        <div>
            <p class="color-green font-unbounded-regular font-size36">ВРАЧИ</p>
            <p class="color-dark font-size14 font-unbounded-regular">{DOCTOR_TASK_NAME}</p>
        </div>
        <form action="/includes/edit-doctorCard.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="doctor_id" value="{DOCTOR_ID}">
            <div class="input-space">
                <div style="display: flex; flex-direction: row; gap: 50px; align-items: center;">
                    <label class="color-dark font-size-16 font-unbounded-regular" style="width: 195px;">ФИО</label>
                    <input type="text" name="fio" value="{DOCTOR_FIO}" class="input-field font-size-16 font-unbounded-regular" required style="width: 25vw;">
                </div>
            </div>
            <div class="input-space">
                <div style="display: flex; flex-direction: row; gap: 50px; align-items: center;">
                    <label class="color-dark font-size-16 font-unbounded-regular" style="width: 195px;">Специальность</label>
                    <input type="text" name="specialization" value="{DOCTOR_SPEC}" class="input-field font-size-16 font-unbounded-regular" required style="width: 25vw;">
                </div>
            </div>
            <div class="input-space">
                <div style="display: flex; flex-direction: row; gap: 50px; align-items: center;">
                    <label class="color-dark font-size-16 font-unbounded-regular" style="width: 195px;">Порядковый номер</label>
                    <input type="text" name="position" value="{DOCTOR_POSITION}" class="input-field font-size-16 font-unbounded-regular" required style="width: 25vw;">
                </div>
            </div>
            <div class="input-space">
                <div style="display: flex; flex-direction: row; gap: 50px; align-items: center;">
                    <label class="color-dark font-size-16 font-unbounded-regular" style="width: 195px;">Видимость</label>
                    <select name="visible" class="input-field font-size-16 font-unbounded-regular" style="cursor: pointer; width: 27vw;">
                        <option value="1" {SELECTED_VISIBLE}>Виден</option>
                        <option value="0" {SELECTED_HIDDEN}>Скрыт</option>
                    </select>
                </div>
            </div>
            <div class="input-space">
                <div style="display: flex; flex-direction: row; gap: 50px; align-items: center;">
                    <label class="color-dark font-size-16 font-unbounded-regular" style="width: 195px;">Фото врача</label>
                    <!--<input type="file" name="image" class="input-field font-size-16 font-unbounded-regular" accept="image/*">-->
                    <div style="display: flex; flex-direction: row; gap: 20px; align-items: center;">
                        <div class="input-file">
                            <input type="file" name="image" id="doctor-photo" accept="image/jpeg,image/png,image/jpg">
                            <span class="input-file-btn">Выбрать файл</span>
                        </div>
                        <div class="doctor-preview" id="doctor-photo-preview">
                            {DOCTOR_PHOTO_PREVIEW}
                        </div>
                        <div class="input-file-list" id="doctor-photo-list" style="display: none;"></div>
                    </div>
                </div>
            </div>
            <div class="button-place">
                <button type="submit" class="font-size18 font-unbounded-regular editSave-btn">Сохранить</button>
                <a href="/templates/mainPage.php?page=doctors" class="font-size18 font-unbounded-regular editCancel-btn" style="margin-left: 40px; text-decoration: none;">Отмена</a>
            </div>
        </form>
    </div>
</div>
<script>
    {SUCCESS_SCRIPT}
    {ERROR_SCRIPT}
</script>
<script src="../admin.js"></script>
</body>
</html>