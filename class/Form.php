<?php
<<<<<<< HEAD
// Class Form sederhana untuk kompatibilitas pola Praktikum 10.
class Form
{
    public static function input(string $label,string $name,string $type='text',array $attrs=[]): string
    {
        $safe=htmlspecialchars($name,ENT_QUOTES,'UTF-8'); $a='';
        foreach($attrs as $k=>$v) $a.=' '.htmlspecialchars($k,ENT_QUOTES,'UTF-8').'="'.htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8').'"';
        return '<label for="'.$safe.'">'.htmlspecialchars($label,ENT_QUOTES,'UTF-8').'</label><input id="'.$safe.'" name="'.$safe.'" type="'.htmlspecialchars($type,ENT_QUOTES,'UTF-8').'"'.$a.'>';
    }
}
=======
/**
 * Class library Form - membangun form HTML secara dinamis.
 * Tipe field: text, textarea, select, radio, checkbox, password, date, number, email
 */
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * @param string $name    nama field
     * @param string $label   label field
     * @param string $type    tipe field
     * @param array  $options pilihan (untuk select/radio/checkbox) [value => label]
     * @param array  $extra   opsional: value (nilai default), required (bool), error (pesan)
     */
    public function addField($name, $label, $type = "text", $options = [], $extra = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "number", "email"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label,
            "type" => $type, "options" => $options,
            "value" => $extra["value"] ?? null,
            "required" => !empty($extra["required"]),
            "error" => $extra["error"] ?? ""
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table>';
        foreach ($this->fields as $field) {
            $name  = $this->e($field["name"]);
            $value = $field["value"];
            $req   = $field["required"] ? ' required' : '';
            echo '<tr><td><label>' . $this->e($field["label"])
                . ($field["required"] ? ' *' : '') . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . '>'
                        . $this->e($value) . '</textarea>';
                    break;
                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$value === (string)$v) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$value === (string)$v) ? ' checked' : '';
                        echo '<label><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $chk . $req . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "checkbox":
                    $checked = is_array($value) ? array_map('strval', $value) : [];
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, $checked, true) ? ' checked' : '';
                        echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;
                case "date":
                case "number":
                case "email":
                    echo '<input type="' . $field["type"] . '" name="' . $name
                        . '" value="' . $this->e($value) . '"' . $req . '>';
                    break;
                default:
                    echo '<input type="text" name="' . $name
                        . '" value="' . $this->e($value) . '"' . $req . '>';
            }
            if ($field["error"] !== "") {
                echo '<br><small class="error">' . $this->e($field["error"]) . '</small>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">'
            . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
?>
>>>>>>> origin/main
