<tr>
    <td>{ID}</td>
    <td>{NAME}</td>
    <td>{LINK}</td>
    <td>{POSITION}</td>
    <td>{VISIBLE}</td>
    <td class="actions">
        <button class="action-btn edit" onclick="window.location.href= '/templates/mainPage.php?edit_id={ID}'">
            <img src="{SITE}/sanat-images/adminPanel-editIcon.svg">
        </button>
        <button class="action-btn delete" onclick="if(confirm('Вы действительно хотите удалить пункт меню?')) window.location.href= '/includes/delete-menuItem.php?id={ID}'">
            <img src="{SITE}/sanat-images/adminPanel-deleteIcon.svg">
        </button>
    </td>
</tr>