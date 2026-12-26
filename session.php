<?php
// Vercel par file session nahi tikta, isliye session database me
class DbSession implements SessionHandlerInterface {
    private $db;
    public function open($p, $n): bool { $this->db = db_connect(); return true; }
    public function close(): bool { return true; }
    public function read($id): string|false {
        $s = $this->db->prepare('SELECT data FROM sessions WHERE id=? AND updated > ?');
        $min = time() - 7200; $s->bind_param('si', $id, $min); $s->execute();
        return $s->get_result()->fetch_row()[0] ?? '';
    }
    public function write($id, $data): bool {
        $s = $this->db->prepare('REPLACE INTO sessions (id, data, updated) VALUES (?,?,?)');
        $now = time(); $s->bind_param('ssi', $id, $data, $now); return $s->execute();
    }
    public function destroy($id): bool {
        $s = $this->db->prepare('DELETE FROM sessions WHERE id=?'); $s->bind_param('s', $id); return $s->execute();
    }
    public function gc($max): int|false { return 0; }
}
session_set_save_handler(new DbSession(), true);
