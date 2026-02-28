import { Head, Link, useForm } from '@inertiajs/react';
import MovieCard from './Components/MovieCard';
// import Layout from '../Layout';
import Layout from './Layout';

export default function Index({ movies, filters }) {
    const { data, setData, get, processing } = useForm({
        search: filters.search || '',
    });

    const handleSearch = (e) => {
        e.preventDefault();
        get(route('movies.index'), { preserveState: true });
    };

    return (
        <Layout>
            <Head title="Movies" />
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                {/* Search Form */}
                <form onSubmit={handleSearch} className="mb-8 flex gap-2">
                    <input
                        type="text"
                        value={data.search}
                        onChange={e => setData('search', e.target.value)}
                        placeholder="Search by title..."
                        className="flex-1 rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    />
                    <button
                        type="submit"
                        disabled={processing}
                        className="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 disabled:opacity-50"
                    >
                        Search
                    </button>
                </form>

                {/* Movie Grid */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    {movies.map(movie => (
                        <MovieCard key={movie.id} movie={movie} />
                    ))}
                </div>

                {movies.length === 0 && (
                    <p className="text-center text-gray-500 mt-8">No movies found.</p>
                )}
            </div>
        </Layout>
    );
}