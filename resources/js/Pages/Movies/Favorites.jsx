import { Head } from '@inertiajs/react';
// import Layout from '../Layout';
import MovieCard from './Components/MovieCard';
import Layout from './Layout';

export default function Favorites({ movies }) {
    return (
        <Layout>
            <Head title="Favorite Movies" />
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <h1 className="text-2xl font-bold mb-6">Your Favorite Movies</h1>
                {movies.length === 0 ? (
                    <p className="text-gray-500">You haven't added any favorites yet.</p>
                ) : (
                    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        {movies.map(movie => (
                            <MovieCard key={movie.id} movie={movie} />
                        ))}
                    </div>
                )}
            </div>
        </Layout>
    );
}