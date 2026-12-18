import { useEffect, useState } from 'react';
import { buatUlasan, getUlasan } from '../services/api';
import Pemberitahuan from './Pemberitahuan';

export default function UlasanKonser({ konserId }) {
    const [ulasan, setUlasan] = useState([]);
    const [rataRata, setRataRata] = useState(null);
    const [totalUlasan, setTotalUlasan] = useState(0);
    const [memuat, setMemuat] = useState(true);
    const [error, setError] = useState('');

    const [form, setForm] = useState({
        kode_pesanan: '',
        rating: 5,
        komentar: '',
    });

    const [pesanError, setPesanError] = useState('');
    const [pesanSukses, setPesanSukses] = useState('');
    const [errors, setErrors] = useState({});
    const [mengirim, setMengirim] = useState(false);

    async function muatUlasan() {
        setMemuat(true);
        setError('');

        try {
            const hasil = await getUlasan(konserId);
            setUlasan(hasil.data ?? []);
            setRataRata(hasil.rata_rata);
            setTotalUlasan(hasil.total_ulasan);
        } catch (err) {
            setError(err.message);
        } finally {
            setMemuat(false);
        }
    }

    useEffect(() => {
        muatUlasan();
    }, [konserId]);

    function ubah(e) {
        const { name, value } = e.target;

        setForm((lama) => ({
            ...lama,
            [name]: value,
        }));
    }

    async function kirim(e) {
        e.preventDefault();

        if (mengirim) return;

        setMengirim(true);
        setErrors({});
        setPesanError('');
        setPesanSukses('');

        try {
            await buatUlasan({
                kode_pesanan: form.kode_pesanan.trim(),
                rating: Number(form.rating),
                komentar: form.komentar.trim(),
            });

            setPesanSukses('Ulasan berhasil dikirim!');
            setForm({
                kode_pesanan: '',
                rating: 5,
                komentar: '',
            });

            await muatUlasan();
        } catch (err) {
            if (err.status === 422) {
                setErrors(err.errors);
            } else {
                setPesanError(err.message);
            }
        } finally {
            setMengirim(false);
        }
    }

    return (
        <section className="ulasan-konser">
            <h2>Ulasan Konser</h2>

            <div className="ringkasan-ulasan">
                <h3>
                    {rataRata === null
                        ? 'Belum ada ulasan'
                        : `${Number(rataRata).toFixed(1)} / 5`}
                </h3>

                {rataRata !== null && (
                    <p className="bintang">
                        {'★'.repeat(Math.round(Number(rataRata)))}
                        {'☆'.repeat(5 - Math.round(Number(rataRata)))}
                    </p>
                )}

                <p>{totalUlasan} ulasan</p>
            </div>

            {memuat && <Pemberitahuan>Memuat ulasan...</Pemberitahuan>}

            {error && (
                <Pemberitahuan jenis="error">{error}</Pemberitahuan>
            )}

            {!memuat && !error && ulasan.length === 0 && (
                <Pemberitahuan>
                    Belum ada ulasan untuk konser ini.
                </Pemberitahuan>
            )}

            {!memuat && ulasan.map((item) => (
                <article className="item-ulasan" key={item.id}>
                    <div className="bintang">
                        {'★'.repeat(item.rating)}
                        {'☆'.repeat(5 - item.rating)}
                    </div>

                    <strong>{item.nama_pemesan}</strong>
                    <p>{item.komentar}</p>

                    <small>
                        {item.dibuat}
                    </small>
                </article>
            ))}

            <form className="form" onSubmit={kirim} noValidate>
                <h3>Tulis Ulasan</h3>

                {pesanSukses && (
                    <Pemberitahuan jenis="sukses">
                        {pesanSukses}
                    </Pemberitahuan>
                )}

                {pesanError && (
                    <Pemberitahuan jenis="error">
                        {pesanError}
                    </Pemberitahuan>
                )}

                <label>
                    Kode pesanan
                    <input
                        name="kode_pesanan"
                        value={form.kode_pesanan}
                        onChange={ubah}
                        placeholder="Masukkan kode pesanan"
                        required
                    />
                    {errors.kode_pesanan && (
                        <small className="salah">
                            {errors.kode_pesanan[0]}
                        </small>
                    )}
                </label>

                <label>
                    Rating
                    <select
                        name="rating"
                        value={form.rating}
                        onChange={ubah}
                    >
                        {[5, 4, 3, 2, 1].map((nilai) => (
                            <option key={nilai} value={nilai}>
                                {nilai} Bintang
                            </option>
                        ))}
                    </select>
                </label>

                <label>
                    Komentar
                    <textarea
                        name="komentar"
                        value={form.komentar}
                        onChange={ubah}
                        placeholder="Bagikan pengalaman konsermu..."
                        rows="4"
                        maxLength="1000"
                        required
                    />
                    {errors.komentar && (
                        <small className="salah">
                            {errors.komentar[0]}
                        </small>
                    )}
                </label>

                <button
                    type="submit"
                    className="tombol"
                    disabled={mengirim}
                >
                    {mengirim ? 'Mengirim...' : 'Kirim Ulasan'}
                </button>
            </form>
        </section>
    );
}
